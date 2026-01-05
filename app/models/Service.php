<?php
class Service
{
    public function all()
    {
        $stmt = db()->query("SELECT * FROM services ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = db()->prepare("SELECT * FROM services WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function packagesByService($serviceId)
    {
        $stmt = db()->prepare("SELECT * FROM packages WHERE service_id = :sid ORDER BY price ASC");
        $stmt->execute([':sid' => $serviceId]);
        return $stmt->fetchAll();
    }

    public function createService($name, $description)
    {
        $stmt = db()->prepare("INSERT INTO services (name, description) VALUES (:n, :d)");
        return $stmt->execute([':n' => $name, ':d' => $description]);
    }

    public function createPackage($serviceId, $name, $price)
    {
        $stmt = db()->prepare("INSERT INTO packages (service_id, name, price) VALUES (:sid, :n, :p)");
        return $stmt->execute([':sid' => $serviceId, ':n' => $name, ':p' => $price]);
    }

    public function allWithPackages()
    {
        $services = $this->all();
        foreach ($services as &$s) {
            $s['packages'] = $this->packagesByService($s['id']);
        }
        return $services;
    }
}
