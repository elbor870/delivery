<?php
class Courier extends Model
{
    public function getAll(): array
    {
        $sql = "SELECT c.*, COUNT(o.id) AS total_orders,
                SUM(CASE WHEN o.status='Доставлен' THEN 1 ELSE 0 END) AS delivered_orders,
                CASE WHEN COUNT(o.id)=0 THEN 0
                     ELSE ROUND(SUM(CASE WHEN o.status='Доставлен' THEN 1 ELSE 0 END) / COUNT(o.id) * 5, 2)
                END AS calculated_rating
                FROM couriers c LEFT JOIN orders o ON o.courier_id=c.id
                GROUP BY c.id ORDER BY c.full_name";
        return $this->db->query($sql)->fetchAll();
    }
    public function getById(int $id): ?array
    {
        $s=$this->db->prepare('SELECT * FROM couriers WHERE id=?'); $s->execute([$id]); return $s->fetch() ?: null;
    }
    public function create(array $d): int
    {
        $s=$this->db->prepare('INSERT INTO couriers(full_name,phone) VALUES(?,?)');
        $s->execute([$d['full_name'],$d['phone']]); return (int)$this->db->lastInsertId();
    }
    public function update(int $id,array $d): bool
    {
        $s=$this->db->prepare('UPDATE couriers SET full_name=?, phone=? WHERE id=?');
        return $s->execute([$d['full_name'],$d['phone'],$id]);
    }
}
