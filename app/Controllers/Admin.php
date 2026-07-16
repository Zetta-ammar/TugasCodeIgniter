<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\FeedbackModel;


class Admin extends BaseController
{
    protected $articleModel;
    protected $feedbackModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
        $this->feedbackModel = new FeedbackModel();
        helper(['form']);
    }

    // 1. Dashboard
    public function index()
    {
        $data = [
            'total_articles'  => $this->articleModel->countAllResults(),
            'total_feedbacks' => $this->feedbackModel->countAllResults()
        ];
        return view('admin/dashboard', $data);
    }

    // 2. List Artikel
    public function articleList()
    {
        $data['articles'] = $this->articleModel->findAll();
        return view('admin/article_list', $data);
    }

    // 3. Tambah Artikel (Tampilan & Proses)
    // 3. Tambah Artikel (Tampilan & Proses)
    public function articleCreate()
    {
        // GANTI BARIS INI (Gunakan ->is('post'))
        if ($this->request->is('post')) {
            // Validasi Form
            $rules = [
                'title'  => 'required|min_length[5]',
                'status' => 'required|in_list[publish,draft]'
            ];

            if (!$this->validate($rules)) {
                return view('admin/article_create', ['validation' => $this->validator]);
            }

            $this->articleModel->insert([
                'title'   => $this->request->getPost('title'),
                'content' => $this->request->getPost('content'),
                'status'  => $this->request->getPost('status'),
            ]);

            return redirect()->to('admin/article')->with('success', 'Artikel baru berhasil ditambahkan');
        }

        return view('admin/article_create');
    }

    // 4. Edit Artikel (Tampilan & Proses)
    // 4. Edit Artikel (Tampilan & Proses)
    public function articleEdit($id)
    {
        $article = $this->articleModel->find($id);
        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // GANTI BARIS INI (Gunakan ->is('post'))
        if ($this->request->is('post')) {
            // Validasi Form
            $rules = [
                'title'  => 'required|min_length[5]',
                'status' => 'required|in_list[publish,draft]'
            ];

            if (!$this->validate($rules)) {
                return view('admin/article_edit', [
                    'validation' => $this->validator,
                    'article'    => $article
                ]);
            }

            $this->articleModel->update($id, [
                'title'   => $this->request->getPost('title'),
                'content' => $this->request->getPost('content'),
                'status'  => $this->request->getPost('status'),
            ]);

            return redirect()->to('admin/article')->with('success', 'Artikel berhasil diperbarui');
        }

        return view('admin/article_edit', ['article' => $article]);
    }

    // 5. Hapus Artikel
    public function articleDelete($id)
    {
        $this->articleModel->delete($id);
        return redirect()->to('admin/article')->with('success', 'Artikel berhasil dihapus');
    }
    

    // 6. List Feedback & Form Simulasi Tambah Feedback
    // 6. List Feedback
    public function feedback()
    {
        // GANTI BARIS INI (Gunakan ->is('post'))
        if ($this->request->is('post')) {
            // Validasi Feedback
            $rules = [
                'name'    => 'required|min_length[3]',
                'email'   => 'required|valid_email',
                'message' => 'required'
            ];

            if (!$this->validate($rules)) {
                return view('admin/feedback_list', [
                    'validation' => $this->validator,
                    'feedbacks'  => $this->feedbackModel->findAll()
                ]);
            }

            $this->feedbackModel->insert([
                'name'    => $this->request->getPost('name'),
                'email'   => $this->request->getPost('email'),
                'message' => $this->request->getPost('message'),
            ]);

            return redirect()->to('admin/feedback')->with('success', 'Feedback Anda berhasil dikirim');
        }

        $data['feedbacks'] = $this->feedbackModel->findAll();
        return view('admin/feedback_list', $data);
    }

    // Fungsi halaman depan untuk pembaca / pengunjung blog
   // Fungsi halaman depan untuk pembaca & form feedback
    public function blogUtama()
    {
        // 1. Proses jika ada pembaca yang mengirim feedback (POST)
        if ($this->request->is('post')) {
            $rules = [
                'name'    => 'required|min_length[3]',
                'email'   => 'required|valid_email',
                'message' => 'required'
            ];

            if (!$this->validate($rules)) {
                // Jika validasi gagal, kembalikan ke halaman dengan membawa pesan error
                return view('blog_pembaca', [
                    'validation' => $this->validator,
                    'articles'   => $this->articleModel->where('status', 'publish')->orderBy('created_at', 'DESC')->findAll()
                ]);
            }

            // Simpan feedback ke database
            $this->feedbackModel->insert([
                'name'    => $this->request->getPost('name'),
                'email'   => $this->request->getPost('email'),
                'message' => $this->request->getPost('message'),
            ]);

            // Redirect kembali ke /blog dengan flashdata sukses
            return redirect()->to('blog')->with('success', 'Terima kasih! Feedback Anda berhasil dikirim.');
        }

        // 2. Tampilan default ketika halaman diakses biasa (GET)
        $data['articles'] = $this->articleModel->where('status', 'publish')->orderBy('created_at', 'DESC')->findAll();
        return view('blog_pembaca', $data);
    }

    
}