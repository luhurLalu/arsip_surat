<?php

namespace App\Controllers;

use App\Models\SuratMasukModel;

class SuratMasuk extends BaseController
{
    protected $suratMasuk;

    // Hapus banyak data sekaligus
    public function bulkdelete()
    {
    $this->checkRole(['admin','staff']);
        $ids = $this->request->getPost('ids');
        if (!$ids || !is_array($ids)) {
            return redirect()->to('suratmasuk')->with('error', 'Tidak ada data yang dipilih.');
        }
        $deleted = 0;
        foreach ($ids as $id) {
            $surat = $this->suratMasuk->find($id);
            if ($surat) {
                if (!empty($surat['file_surat']) && file_exists('uploads/suratmasuk/' . $surat['file_surat'])) {
                    unlink('uploads/suratmasuk/' . $surat['file_surat']);
                }
                $this->suratMasuk->delete($id);
                $deleted++;
            }
        }
        return redirect()->to('suratmasuk')->with('success', $deleted . ' surat berhasil dihapus.');
    }



    public function __construct()
    {
        $this->suratMasuk = new SuratMasukModel();
    }



    // create() removed: creation handled via modal in index view
    public function store()
    {
    $this->checkRole(['admin','staff']);
        $validation = \Config\Services::validation();

        $rules = [
            'nomor_surat'     => 'required',
            'pengirim'        => 'required',
            'tanggal_terima'  => 'required|valid_date',
            'perihal'         => 'required',
            'isi_disposisi'   => 'permit_empty',
            'tgl_disposisi'   => 'permit_empty|valid_date',
            'file_surat'      => 'uploaded[file_surat]|max_size[file_surat,2048]|mime_in[file_surat,application/pdf,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $validation->listErrors());
        }

        // Validasi nomor surat unik
        $nomorSurat = $this->request->getPost('nomor_surat');
        $existing = $this->suratMasuk->where('nomor_surat', $nomorSurat)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Nomor surat sudah ada di database, silakan gunakan nomor lain.');
        }

        $fileName = null;
        $file = $this->request->getFile('file_surat');
        if ($file && $file->isValid()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/suratmasuk', $fileName);
        }

        $tujuanSurat = $this->request->getPost('tujuan_surat');
        // support case-insensitive 'Lainnya' (e.g. LAINNYA)
        if (strtolower(trim((string) $tujuanSurat)) === 'lainnya') {
            $tujuanSurat = $this->request->getPost('tujuan_surat_lainnya');
        }

        // Treat disposisi fields as optional; if empty store a single dash '-'
        $isiDisposisi = trim((string) $this->request->getPost('isi_disposisi'));
        if ($isiDisposisi === '') {
            $isiDisposisi = '-';
        }

        $tglDisposisi = trim((string) $this->request->getPost('tgl_disposisi'));
        if ($tglDisposisi === '') {
            $tglDisposisi = '-';
        }

        $this->suratMasuk->save([
            'nomor_surat'    => $nomorSurat,
            'pengirim'       => $this->request->getPost('pengirim'),
            'tujuan_surat'   => $tujuanSurat,
            'tanggal_terima' => $this->request->getPost('tanggal_terima'),
            'perihal'        => $this->request->getPost('perihal'),
            'file_surat'     => $fileName,
            'isi_disposisi'  => $isiDisposisi,
            'tgl_disposisi'  => $tglDisposisi,
        ]);

        return redirect()->to('suratmasuk')->with('success', 'Data berhasil disimpan.');
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $builder = $this->suratMasuk;

        if ($keyword) {
            $builder->like('nomor_surat', $keyword)
                    ->orLike('pengirim', $keyword)
                    ->orLike('perihal', $keyword);
        }

    // Show at least 25 per page but expand to the total count so small datasets
    // (like currently 31) are shown entirely on the index page as requested.
    $total = (int) $this->suratMasuk->countAll();
    $perPage = max(25, $total);
    $data['suratmasuk'] = $builder->orderBy('tanggal_terima', 'DESC')->paginate($perPage);
    $data['pager'] = $builder->pager ?? service('pager');
        $data['keyword'] = $keyword;
        return view('suratmasuk/index', $data);
    }



    public function detail($id)
    {
        $surat = $this->suratMasuk->find($id);
        if (!$surat) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Surat tidak ditemukan");
        }

        return view('suratmasuk/detail', ['surat' => $surat]);
    }

    public function edit($id)
    {
    // Edit page removed: editing is handled via modal in the index page.
    return redirect()->to('suratmasuk');
    }

    public function update($id)
    {
    $this->checkRole(['admin','staff']);
        $rules = [
            'nomor_surat'    => 'required',
            'pengirim'       => 'required',
            'tanggal_terima' => 'required|valid_date',
            'perihal'        => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        // Ambil tujuan_surat dari dropdown, jika Lainnya ambil dari input manual
        $tujuanSurat = $this->request->getPost('tujuan_surat');
        // support case-insensitive 'Lainnya'
        if (strtolower(trim((string) $tujuanSurat)) === 'lainnya') {
            $tujuanSurat = $this->request->getPost('tujuan_surat_lainnya');
        }

        // Treat disposisi fields as optional; if empty store a single dash '-'
        $isiDisposisi = trim((string) $this->request->getPost('isi_disposisi'));
        if ($isiDisposisi === '') {
            $isiDisposisi = '-';
        }

        $tglDisposisi = trim((string) $this->request->getPost('tgl_disposisi'));
        if ($tglDisposisi === '') {
            $tglDisposisi = '-';
        }

        // Only allow admin to change nomor_surat; otherwise keep current
        $current = $this->suratMasuk->find($id);
        $data = [
            'nomor_surat'    => session()->get('role') === 'admin' ? $this->request->getPost('nomor_surat') : ($current['nomor_surat'] ?? ''),
            'pengirim'       => $this->request->getPost('pengirim'),
            'tujuan_surat'   => $tujuanSurat,
            'tanggal_terima' => $this->request->getPost('tanggal_terima'),
            'perihal'        => $this->request->getPost('perihal'),
            'isi_disposisi'  => $isiDisposisi,
            'tgl_disposisi'  => $tglDisposisi,
        ];

        $file = $this->request->getFile('file_surat');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move('uploads/suratmasuk', $newName);
            $data['file_surat'] = $newName;
        }

        $this->suratMasuk->update($id, $data);
        return redirect()->to('suratmasuk')->with('success', 'Data berhasil diupdate.');
    }

    public function delete($id)
    {
    $this->checkRole(['admin','staff']);
        $surat = $this->suratMasuk->find($id);
        if ($surat) {
            if (!empty($surat['file_surat']) && file_exists('uploads/suratmasuk/' . $surat['file_surat'])) {
                unlink('uploads/suratmasuk/' . $surat['file_surat']);
            }

            $this->suratMasuk->delete($id);
            return redirect()->to('suratmasuk')->with('success', 'Data berhasil dihapus.');
        }

        return redirect()->to('suratmasuk')->with('error', 'Data tidak ditemukan.');
    }

    public function cleanup()
    {
    $files = scandir('uploads/suratmasuk/');
    $dataFileSurat = $this->suratMasuk->select('file_surat')->findColumn('file_surat');

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            if (!in_array($file, $dataFileSurat)) {
                unlink('uploads/suratmasuk/' . $file);
            }
        }

        return redirect()->to('suratmasuk')->with('success', 'File tak terpakai berhasil dibersihkan.');
    }
}