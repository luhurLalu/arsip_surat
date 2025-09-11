<?php

namespace App\Controllers;

use App\Models\SuratKeluarModel;

class SuratKeluar extends BaseController
{
    protected $suratKeluar;

    public function __construct()
    {
        $this->suratKeluar = new SuratKeluarModel();
    }

    // 📄 Tampilkan semua surat keluar
    public function index()
    {
    $perPage = 25;
    $data['suratkeluar'] = $this->suratKeluar->orderBy('tanggal_kirim', 'DESC')->paginate($perPage);
    $data['pager'] = $this->suratKeluar->pager;
        return view('suratkeluar/index', $data);
    }

    // ➕ Form tambah
    public function create()
    {
    // View `suratkeluar/create` removed — UI uses a modal from index.
    // Redirect to index to keep the route safe-to-call.
    return redirect()->to('suratkeluar');
    }

    // ✅ Simpan surat keluar baru
    public function store()
    {
    $this->checkRole(['admin','staff']);
        $validation = \Config\Services::validation();
        $rules = [
            'nomor_surat'    => 'required',
            'pengirim'       => 'required',
            'tujuan_surat'   => 'required',
            // front-end uses `tanggal_surat` — map to DB `tanggal_kirim` when saving
            'tanggal_surat'  => 'required|valid_date',
            'perihal'        => 'required',
            'file_surat'     => 'uploaded[file_surat]|max_size[file_surat,2048]|ext_in[file_surat,pdf,jpg,jpeg,png]'
        ];

        // Validasi nomor surat unik
        $nomorSurat = $this->request->getPost('nomor_surat');
        $existing = $this->suratKeluar->where('nomor_surat', $nomorSurat)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Nomor surat sudah ada di database, silakan gunakan nomor lain.');
        }

        $file = $this->request->getFile('file_surat');
        $fileName = $file->getRandomName();
        $file->move('uploads/suratkeluar', $fileName);
        $pengirim = $this->request->getPost('pengirim');
    $tujuanSurat = $this->request->getPost('tujuan_surat');
        // support case-insensitive value for "Lainnya" (e.g. LAINNYA)
        if (strtolower(trim((string) $tujuanSurat)) === 'lainnya') {
            $tujuanSurat = $this->request->getPost('tujuan_surat_lainnya');
        }
        $this->suratKeluar->save([
            'nomor_surat'   => $nomorSurat,
            'pengirim'      => $pengirim,
            'tujuan_surat'  => $tujuanSurat,
            'tujuan'        => $tujuanSurat,
            // map posted tanggal_surat -> DB tanggal_kirim
            'tanggal_kirim' => $this->request->getPost('tanggal_surat'),
            'perihal'       => $this->request->getPost('perihal'),
            'file_surat'    => $fileName
        ]);
        return redirect()->to('suratkeluar')->with('success', 'Data berhasil disimpan.');
    }

    // 🧐 Lihat detail surat keluar
    public function detail($id)
    {
        $data['surat'] = $this->suratKeluar->find($id);
        return view('suratkeluar/detail', $data);
    }

    // ✏️ Form edit
    public function edit($id)
    {
        // Edit page removed: editing is handled via modal in the index page.
        // Redirect to index to keep the route safe-to-call.
        return redirect()->to('suratkeluar');
    }

    // 🔁 Update surat keluar
    public function update($id)
    {
    $this->checkRole(['admin','staff']);
        $rules = [
            'nomor_surat'   => 'required',
            'tujuan_surat'  => 'required',
            'pengirim'      => 'required',
            // accept front-end field nama `tanggal_surat`
            'tanggal_surat' => 'required|valid_date',
            'perihal'       => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }
        $tujuanSurat = $this->request->getPost('tujuan_surat');
        // support case-insensitive value for "Lainnya"
        if (strtolower(trim((string) $tujuanSurat)) === 'lainnya') {
            $tujuanSurat = $this->request->getPost('tujuan_surat_lainnya');
        }
        // Ambil data saat ini supaya kita tidak menimpa nomor_surat untuk non-admin
        $current = $this->suratKeluar->find($id);
        $data = [
            'nomor_surat'   => session()->get('role') === 'admin' ? $this->request->getPost('nomor_surat') : ($current['nomor_surat'] ?? ''),
            'pengirim'      => $this->request->getPost('pengirim'),
            'tujuan_surat'  => $tujuanSurat,
            'tujuan'        => $tujuanSurat,
            // map posted tanggal_surat -> DB tanggal_kirim
            'tanggal_kirim' => $this->request->getPost('tanggal_surat'),
            'perihal'       => $this->request->getPost('perihal'),
        ];
        $file = $this->request->getFile('file_surat');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move('uploads/suratkeluar', $newName);
            $data['file_surat'] = $newName;
        }
        $this->suratKeluar->update($id, $data);
        return redirect()->to('suratkeluar')->with('success', 'Data berhasil diupdate.');
    }

    // ❌ Hapus surat keluar
    public function delete($id)
    {
    $this->checkRole(['admin','staff']);
        $surat = $this->suratKeluar->find($id);
        if ($surat) {
            if ($surat['file_surat'] && file_exists('uploads/suratkeluar/' . $surat['file_surat'])) {
                unlink('uploads/suratkeluar/' . $surat['file_surat']);
            }
            $this->suratKeluar->delete($id);
            return redirect()->to('suratkeluar')->with('success', 'Data berhasil dihapus.');
        }
        return redirect()->to('suratkeluar')->with('error', 'Data tidak ditemukan.');
    }
    public function cleanup()
    {
    $files = scandir('uploads/suratkeluar/');
    // Only fetch the single column we need to reduce memory usage.
    $dataFileSurat = $this->suratKeluar->select('file_surat')->findColumn('file_surat');

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            if (!in_array($file, $dataFileSurat)) {
                unlink('uploads/suratkeluar/' . $file);
            }
        }

        return redirect()->to('suratkeluar')->with('success', 'File tak terpakai berhasil dibersihkan.');
    }

    // Bulk delete Surat Keluar 
    public function bulkdelete()
    {
    $this->checkRole(['admin','staff']);
        $ids = $this->request->getPost('ids');
        if (!$ids || !is_array($ids)) {
            return redirect()->to('suratkeluar')->with('error', 'Tidak ada data yang dipilih.');
        }
        $deleted = 0;
        foreach ($ids as $id) {
            $surat = $this->suratKeluar->find($id);
            if ($surat) {
                if ($surat['file_surat'] && file_exists('uploads/suratkeluar/' . $surat['file_surat'])) {
                    unlink('uploads/suratkeluar/' . $surat['file_surat']);
                }
                $this->suratKeluar->delete($id);
                $deleted++;
            }
        }
        if ($deleted > 0) {
            return redirect()->to('suratkeluar')->with('success', "$deleted data berhasil dihapus.");
        } else {
            return redirect()->to('suratkeluar')->with('error', 'Tidak ada data yang dihapus.');
        }
    }
}
