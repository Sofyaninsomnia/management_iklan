<?php
class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Iklan_Model');
    }

    public function index()
    {
        // $data['jumlah_aktif'] = $this->Iklan_Model->get_dashboard_data('aktif');
        // $data['jumlah_akan_berakhir'] = $this->Iklan_Model->get_dashboard_data('akan berakhir');
        // $data['jumlah_tidak_aktif ']= $this->Iklan_Model->get_dashboard_data('tidak aktif');
        $data['iklan']      = $this->Iklan_Model->get_all_iklan();
        $this->load->view('dashboard', $data);
    }
}
