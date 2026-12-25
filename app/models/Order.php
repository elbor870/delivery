<?php
class Order extends Model
{
    public function getAll(?string $status=null): array
    {
        $sql="SELECT o.*, c.full_name AS courier_name FROM orders o LEFT JOIN couriers c ON c.id=o.courier_id";
        if ($status !== null) {
            $s=$this->db->prepare($sql.' WHERE o.status=? ORDER BY o.created_at DESC'); $s->execute([$status]); return $s->fetchAll();
        }
        return $this->db->query($sql.' ORDER BY o.created_at DESC')->fetchAll();
    }
    public function getById(int $id): ?array
    {
        $s=$this->db->prepare('SELECT * FROM orders WHERE id=?'); $s->execute([$id]); return $s->fetch() ?: null;
    }
    public function create(array $d): int
    {
        $s=$this->db->prepare('INSERT INTO orders(courier_id,delivery_address,price,status) VALUES(?,?,?,?)');
        $s->execute([$d['courier_id'] ?: null,$d['delivery_address'],$d['price'],$d['status']]); return (int)$this->db->lastInsertId();
    }
    public function update(int $id,array $d): bool
    {
        $s=$this->db->prepare('UPDATE orders SET courier_id=?, delivery_address=?, price=?, status=? WHERE id=?');
        return $s->execute([$d['courier_id'] ?: null,$d['delivery_address'],$d['price'],$d['status'],$id]);
    }
    public function couriers(): array { return $this->db->query('SELECT id,full_name FROM couriers ORDER BY full_name')->fetchAll(); }
}
