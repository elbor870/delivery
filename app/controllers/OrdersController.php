<?php
class OrdersController extends Controller
{
    private Order $model;
    public function __construct() { $this->model = new Order(); }
    public function list(): void
    {
        $status = isset($_GET['status']) && $_GET['status']!=='' ? (string)$_GET['status'] : null;
        $orders = $this->model->getAll($status);
        View::render('orders/list', ['title'=>'Заказы','orders'=>$orders,'status'=>$status]);
    }
    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verifyCsrf(); $data=$this->input();
            if ($data['delivery_address']==='' || !is_numeric($data['price']) || (float)$data['price']<0) {
                $_SESSION['flash']='Проверьте адрес и стоимость заказа.'; $this->redirect('/orders/create');
            }
            $id=$this->model->create($data); $_SESSION['flash']='Заказ создан.'; $this->redirect('/orders/view/'.$id);
        }
        View::render('orders/form',['title'=>'Новый заказ','order'=>null,'couriers'=>$this->model->couriers()]);
    }
    public function edit(string $id): void
    {
        $order=$this->model->getById((int)$id);
        if (!$order) { http_response_code(404); View::render('errors/404'); return; }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            verifyCsrf(); $data=$this->input();
            if ($data['delivery_address']==='' || !is_numeric($data['price']) || (float)$data['price']<0) {
                $_SESSION['flash']='Проверьте адрес и стоимость.'; $this->redirect('/orders/edit/'.$id);
            }
            $this->model->update((int)$id,$data); $_SESSION['flash']='Заказ обновлён.'; $this->redirect('/orders/view/'.$id);
        }
        View::render('orders/form',['title'=>'Редактирование заказа','order'=>$order,'couriers'=>$this->model->couriers()]);
    }
    public function view(string $id): void
    {
        $order=$this->model->getById((int)$id);
        if (!$order) { http_response_code(404); View::render('errors/404'); return; }
        $_SESSION['recent_orders']=array_values(array_unique(array_merge([(int)$id],$_SESSION['recent_orders'] ?? [])));
        $_SESSION['recent_orders']=array_slice($_SESSION['recent_orders'],0,5);
        $s=Database::getInstance()->prepare('SELECT o.*,c.full_name courier_name FROM orders o LEFT JOIN couriers c ON c.id=o.courier_id WHERE o.id=?');
        $s->execute([(int)$id]); $order=$s->fetch();
        View::render('orders/view',['title'=>'Заказ №'.$id,'order'=>$order,'recent'=>$_SESSION['recent_orders']]);
    }
    private function input(): array
    {
        return ['courier_id'=>(int)($_POST['courier_id'] ?? 0),'delivery_address'=>trim($_POST['delivery_address'] ?? ''),
            'price'=>(float)($_POST['price'] ?? 0),'status'=>(string)($_POST['status'] ?? 'Новый')];
    }
}
