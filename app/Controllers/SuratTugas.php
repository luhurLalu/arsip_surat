<?php

namespace App\Controllers;

use App\Models\SuratTugasModel;

class SuratTugas extends BaseController
{
    protected $suratTugas;

    public function __construct()
    {
        $this->suratTugas = new SuratTugasModel();
    }

    public function index()
    {
    $perPage = 25;
    $data['surattugas'] = $this->suratTugas->orderBy('tanggal_tugas', 'DESC')->paginate($perPage);
    $data['pager'] = $this->suratTugas->pager;
    return view('surattugas/index', $data);
    }

    // create() removed: creation handled via modal in index view

    public function store()
    {
    $this->checkRole(['admin','staff']);
        $validation = \Config\Services::validation();
        $rules = [
            'nomor_surat'    => 'required',
            'tujuan_surat'   => 'required',
            'tanggal_tugas'  => 'required|valid_date',
            'tgl_pelaksanaan' => 'permit_empty|valid_date',
            'perihal'        => 'required',
            'file_surat'     => 'uploaded[file_surat]|max_size[file_surat,2048]|ext_in[file_surat,pdf,jpg,jpeg,png]'
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $validation->listErrors());
        }

        // Validasi nomor surat unik
        $nomorSurat = $this->request->getPost('nomor_surat');
        $existing = $this->suratTugas->where('nomor_surat', $nomorSurat)->first();
        if ($existing) {
            return redirect()->back()->withInput()->with('error', 'Nomor surat sudah ada di database, silakan gunakan nomor lain.');
        }

        $file = $this->request->getFile('file_surat');
        $fileName = $file->getRandomName();
        $file->move('uploads/surattugas', $fileName);

        $tujuanSurat = $this->request->getPost('tujuan_surat');
        // support case-insensitive 'Lainnya'
        if (strtolower(trim((string) $tujuanSurat)) === 'lainnya') {
            $tujuanSurat = $this->request->getPost('tujuan_surat_lainnya');
        }

        $tujuan = $this->request->getPost('tujuan');

        $this->suratTugas->save([
            'nomor_surat'   => $nomorSurat,
            'tujuan'        => $tujuan,
            'tujuan_surat'  => $tujuanSurat,
            'tanggal_tugas' => $this->request->getPost('tanggal_tugas'),
            'tgl_pelaksanaan' => $this->request->getPost('tgl_pelaksanaan') ?: null,
            'perihal'       => $this->request->getPost('perihal'),
            'file_surat'    => $fileName
        ]);
        return redirect()->to('surattugas')->with('success', 'Data berhasil disimpan.');
    }

    public function detail($id)
    {
        $data['surat'] = $this->suratTugas->find($id);
        return view('surattugas/detail', $data);
    }

    public function edit($id)
    {
    // Edit page removed: editing is handled via modal in the index page.
    return redirect()->to('surattugas');
    }

    public function update($id)
    {
    $this->checkRole(['admin','staff']);
        $rules = [
            'nomor_surat'   => 'required',
            'tujuan_surat'  => 'required',
            'tanggal_tugas' => 'required|valid_date',
            'tgl_pelaksanaan' => 'permit_empty|valid_date',
            'perihal'       => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }
        $tujuanSurat = $this->request->getPost('tujuan_surat');
        // support case-insensitive 'Lainnya'
        if (strtolower(trim((string) $tujuanSurat)) === 'lainnya') {
            $tujuanSurat = $this->request->getPost('tujuan_surat_lainnya');
        }
        // Only allow admin to change nomor_surat; otherwise keep current
        $current = $this->suratTugas->find($id);
        $data = [
            'nomor_surat'   => session()->get('role') === 'admin' ? $this->request->getPost('nomor_surat') : ($current['nomor_surat'] ?? ''),
            'tujuan'        => $this->request->getPost('tujuan'),
            'tujuan_surat'  => $tujuanSurat,
            'tanggal_tugas' => $this->request->getPost('tanggal_tugas'),
            'tgl_pelaksanaan' => $this->request->getPost('tgl_pelaksanaan') ?: null,
            'perihal'       => $this->request->getPost('perihal'),
        ];
        $file = $this->request->getFile('file_surat');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move('uploads/surattugas', $newName);
            $data['file_surat'] = $newName;
        }
        $this->suratTugas->update($id, $data);
        return redirect()->to('surattugas')->with('success', 'Data berhasil diupdate.');
    }

    public function delete($id)
    {
    $this->checkRole(['admin','staff']);
        $surat = $this->suratTugas->find($id);
        if ($surat) {
            if ($surat['file_surat'] && file_exists('uploads/surattugas/' . $surat['file_surat'])) {
                unlink('uploads/surattugas/' . $surat['file_surat']);
            }
            $this->suratTugas->delete($id);
            return redirect()->to('surattugas')->with('success', 'Data berhasil dihapus.');
        }
        return redirect()->to('surattugas')->with('error', 'Data tidak ditemukan.');
    }
    public function cleanup()
    {
    $files = scandir('uploads/surattugas/');
    $dataFileSurat = $this->suratTugas->select('file_surat')->findColumn('file_surat');

        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            if (!in_array($file, $dataFileSurat)) {
                unlink('uploads/surattugas/' . $file);
            }
        }

        return redirect()->to('surattugas')->with('success', 'File tak terpakai berhasil dibersihkan.');
    }
    // Bulk delete Surat Tugas 
    public function bulkdelete()
    {
    $this->checkRole(['admin','staff']);
        $ids = $this->request->getPost('ids');
        if (!$ids || !is_array($ids)) {
            return redirect()->to('surattugas')->with('error', 'Tidak ada data yang dipilih.');
        }
        $deleted = 0;
        foreach ($ids as $id) {
            $surat = $this->suratTugas->find($id);
            if ($surat) {
                if ($surat['file_surat'] && file_exists('uploads/surattugas/' . $surat['file_surat'])) {
                    unlink('uploads/surattugas/' . $surat['file_surat']);
                }
                $this->suratTugas->delete($id);
                $deleted++;
            }
        }
        if ($deleted > 0) {
            return redirect()->to('surattugas')->with('success', "$deleted data berhasil dihapus.");
        } else {
            return redirect()->to('surattugas')->with('error', 'Tidak ada data yang dihapus.');
        }
    }
}
