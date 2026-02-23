<?php
include_once __DIR__ . "/../models/m_user.php";

class c_user {

    public $model;

    public function __construct(){
        $this->model = new m_user();
    }

    // =========================
    // TAMPIL DATA
    // =========================
    public function index(){
        return $this->model->getAll();
    }

    // =========================
    // SIMPAN USER
    // =========================
    public function store(){
        $nama     = $_POST['nama'] ?? '';
        $email    = $_POST['email'] ?? '';
        $no_tlp   = $_POST['no_tlp'] ?? '';
        $password = $_POST['password'] ?? '';
        $role     = $_POST['role'] ?? '';

        $this->model->insert($nama, $email, $no_tlp, $password, $role);

        header("Location: /views/admin/user/tampil_data.php");
        exit;
    }

    // =========================
    // UPDATE ROLE
    // =========================
    public function updateRole(){
        $id   = $_POST['id_user'] ?? null;
        $role = $_POST['role'] ?? null;

        if($id && $role){
            $this->model->updateRole($id, $role);
        }

        header("Location: /views/admin/user/tampil_data.php");
        exit;
    }

    // =========================
    // HAPUS USER
    // =========================
    public function destroy($id){
        $this->model->delete($id);

        header("Location: /views/admin/user/tampil_data.php");
        exit;
    }

    // =========================
    // HANDLE AKSI DARI URL
    // =========================
    public function handleAksi(){

        if(isset($_GET['aksi'])){

            // HAPUS
            if($_GET['aksi'] == "hapus"){
                $id = $_GET['id'] ?? null;
                if($id){
                    $this->destroy($id);
                }
            }

            // UPDATE ROLE
            if($_GET['aksi'] == "edit_role"){
                $this->updateRole();
            }
        }
    }
}


// =========================
// JALANKAN AKSI OTOMATIS
// =========================
if(isset($_GET['aksi'])){
    $controller = new c_user();
    $controller->handleAksi();
}