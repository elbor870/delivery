<?php
class CouriersController extends Controller
{
    private Courier $model;
    public function __construct() { $this->model = new Courier(); }
    public function list(): void
    {
        $rows = transformRows($this->model->getAll(), fn($r) => $r);
        View::render('couriers/list', ['title'=>'Курьеры','couriers'=>$rows]);
    }
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verifyCsrf();
            $name=trim($_POST['full_name'] ?? ''); $phone=trim($_POST['phone'] ?? '');
            if ($name==='') { $_SESSION['flash']='Укажите ФИО курьера.'; $this->redirect('/couriers/create'); }
            $this->model->create(['full_name'=>$name,'phone'=>$phone]);
            $_SESSION['flash']='Курьер добавлен.'; $this->redirect('/couriers/list');
        }
        View::render('couriers/form',['title'=>'Новый курьер','courier'=>null]);
    }
    public function edit(string $id): void
    {
        $courier=$this->model->getById((int)$id);
        if (!$courier) { http_response_code(404); View::render('errors/404'); return; }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verifyCsrf();
            $name=trim($_POST['full_name'] ?? '');
            if ($name==='') { $_SESSION['flash']='Укажите ФИО.'; $this->redirect('/couriers/edit/'.$id); }
            $this->model->update((int)$id,['full_name'=>$name,'phone'=>trim($_POST['phone'] ?? '')]);
            $_SESSION['flash']='Данные курьера обновлены.'; $this->redirect('/couriers/list');
        }
        View::render('couriers/form',['title'=>'Редактирование курьера','courier'=>$courier]);
    }
}
