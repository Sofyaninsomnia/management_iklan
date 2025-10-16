<?php
class Tol extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Jalur_Model');
        $this->load->library('form_validation');
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        // var_dump($this->session->flashdata('message'));
        $data['jalur'] = $this->Jalur_Model->get();

        $this->load->view('jalur', $data);
    }

    public function tambah()
    {
        $this->form_validation->set_rules('jalur_tol', 'Jalur Tol', 'required|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Input data tidak valid!');
            redirect('tol'); 
        } else {
            $data = array(
                'jalur_tol' => $this->input->post('jalur_tol')
            );

            $this->Jalur_Model->insert($data);

            $this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
            redirect('tol');
        }
    }

    public function edit($id)
    {
        $data['jalur'] = $this->Jalur_Model->get_by_id($id);

        if (!$data['jalur']) {
            show_404();
        }
        $this->load->view('edit_jalur', $data);
    }

    public function update()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('jalur_tol', 'Jalur Tol', 'required|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Input data tidak valid!');
            redirect('tol'); 
        } else {
            $data = array(
                'jalur_tol' => $this->input->post('jalur_tol')
            );

            $this->Jalur_Model->update($id, $data);
            $this->session->set_flashdata('success', 'Data berhasil diperbarui!!');
            redirect('tol');
        }
    }

    public function hapus($id)
        {
            $this->Jalur_Model->hapus($id);
            $this->session->set_flashdata('success', 'Data berhasil dihapus!!');
            redirect('tol');
        }
}
