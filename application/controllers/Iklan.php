<?php
class Iklan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Iklan_Model');
        $this->load->model('Jalur_Model');
        $this->load->library('pagination');
    }

    public function index()
    {
        $data['daftar_tol'] = $this->Iklan_Model->get_daftar_tol();
        $data['iklan'] = $this->Iklan_Model->get_all_iklan();

        $this->load->view('iklan/index', $data);
    }

    public function filter_data()
    {
        $tol_id = $this->input->post('tol_id');
        $data['iklan'] = $this->Iklan_Model->get_iklan_by_tol_id($tol_id);
        $this->load->view('iklan/table', $data);
    }

    public function tambah()
    {
        $this->form_validation->set_rules('mitra', 'Mitra', 'required|max_length[100]');
        $this->form_validation->set_rules('spk', 'No. SPK/BAK', 'required|max_length[150]');
        $this->form_validation->set_rules('lokasi', 'Lokasi/KM', 'required|max_length[150]');
        $this->form_validation->set_rules('jalur', 'Jalur', 'required|max_length[20]');
        $this->form_validation->set_rules('letak', 'Letak', 'required|max_length[50]');
        $this->form_validation->set_rules('nilai_kontrak', 'Nilai Kontrak', 'required|max_length[100]');
        $this->form_validation->set_rules('awal', 'Awal Kontrak', 'required|max_length[100]');
        $this->form_validation->set_rules('akhir', 'Akhir Kontrak', 'required|max_length[100]');
        $this->form_validation->set_rules('view', 'View', 'required|max_length[100]');
        $this->form_validation->set_rules('status_amandemen', 'Status Amandemen', 'required|max_length[100]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'max_length[300]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Input tidak valid!!');
            redirect('iklan');
        } else {
            $data = array(
                'mitra'                => $this->input->post('mitra'),
                'spk'                  => $this->input->post('spk'),
                'lokasi'               => $this->input->post('lokasi'),
                'jalur'                => $this->input->post('jalur'),
                'letak'                => $this->input->post('letak'),
                'nilai_kontrak'        => $this->input->post('nilai_kontrak'),
                'awal'                 => $this->input->post('awal'),
                'akhir'                => $this->input->post('akhir'),
                'view'                 => $this->input->post('view'),
                'status'               => 'aktif',
                'status_amandemen'     => $this->input->post('status_amandemen'),
                'keterangan'           => $this->input->post('keterangan'),
                'tol_id'           => $this->input->post('tol_id'),
            );

            $this->Iklan_Model->insert($data);

            $this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
            redirect('iklan');
        }
    }

    public function edit($id)
    {
        $data['iklan'] = $this->Iklan_Model->get_by_id($id);
        $data['daftar_tol'] = $this->Jalur_Model->get();

        if (!$data['iklan']) {
            show_404();
        }
        $this->load->view('iklan/edit', $data);
    }

    public function update()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('mitra', 'Mitra', 'required|max_length[100]');
        $this->form_validation->set_rules('spk', 'No. SPK/BAK', 'required|max_length[150]');
        $this->form_validation->set_rules('lokasi', 'Lokasi/KM', 'required|max_length[150]');
        $this->form_validation->set_rules('jalur', 'Jalur', 'required|max_length[20]');
        $this->form_validation->set_rules('letak', 'Letak', 'required|max_length[50]');
        $this->form_validation->set_rules('nilai_kontrak', 'Nilai Kontrak', 'required|max_length[100]');
        $this->form_validation->set_rules('awal', 'Awal Kontrak', 'required|max_length[100]');
        $this->form_validation->set_rules('akhir', 'Akhir Kontrak', 'required|max_length[100]');
        $this->form_validation->set_rules('view', 'View', 'required|max_length[100]');
        $this->form_validation->set_rules('status_amandemen', 'Status Amandemen', 'required|max_length[100]');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'max_length[300]');
        $this->form_validation->set_rules('tol_id', 'Jalur Tol', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Input tidak valid!!');
            redirect('iklan');
        } else {
            $data = array(
                'mitra'                => $this->input->post('mitra'),
                'spk'                  => $this->input->post('spk'),
                'lokasi'               => $this->input->post('lokasi'),
                'jalur'                => $this->input->post('jalur'),
                'letak'                => $this->input->post('letak'),
                'nilai_kontrak'        => $this->input->post('nilai_kontrak'),
                'awal'                 => $this->input->post('awal'),
                'akhir'                => $this->input->post('akhir'),
                'view'                 => $this->input->post('view'),
                'status_amandemen'     => $this->input->post('status_amandemen'),
                'keterangan'           => $this->input->post('keterangan'),
                'tol_id'               => $this->input->post('tol_id')
            );

            $this->Iklan_Model->update($id, $data);
            $this->session->set_flashdata('success', 'Data berhasil diperbarui!');
            redirect('iklan');
        }
    }

    public function delete($id)
    {
        $this->Iklan_Model->delete($id);
        $this->session->set_flashdata('success', 'Data berhasil dihapus!');
        redirect('iklan');
    }

    public function search()
    {
        $keyword = $this->input->post('keyword');
        $data['iklan'] = $this->Iklan_Model->keyword($keyword);
        $data['daftar_tol'] = $this->Iklan_Model->get_daftar_tol();
        $this->load->view('iklan/index', $data);
    }
}
