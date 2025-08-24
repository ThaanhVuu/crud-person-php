<?php

namespace baitap;

require_once __DIR__ . '/Model.php';

use mysqli;
use RuntimeException;

class Service
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Lấy danh sách tất cả person (có phân trang).
     */
    public function getAllPersons(int $page, int $limit): array
    {
        $offset = ($page - 1) * $limit;
        $model = new Model($this->conn);
        return $model->findAll($offset, $limit);
    }

    /**
     * Tìm theo ID.
     */
    public function getPersonById(int $id): Model
    {
        $model = new Model($this->conn);
        $person = $model->findById($id);

        if (!$person) {
            throw new RuntimeException("Person not found with id: $id");
        }
        return $person;
    }

    /**
     * Tạo person mới.
     */
    public function createPerson(string $name, string $gender, string $dob): Model
    {
        $person = new Model($this->conn, null, $name, $gender, $dob);

        $created = $person->create();
        if (!$created) {
            throw new RuntimeException("Failed to create person");
        }
        return $created;
    }

    /**
     * Cập nhật person.
     */
    public function updatePerson(int $id, string $name, string $gender, string $dob): Model
    {
        $person = $this->getPersonById($id);

        $person->setName($name);
        $person->setGender($gender);
        $person->setDob($dob);

        if (!$person->update()) {
            throw new RuntimeException("Update failed for person with id: $id");
        }
        return $person;
    }

    /**
     * Xóa person.
     */
    public function deletePerson(int $id): bool
    {
        $person = $this->getPersonById($id);
        return $person->delete();
    }

    /**
     * Đếm số trang.
     */
    public function countPage(int $limit): int
    {
        if ($limit <= 0) {
            throw new RuntimeException("Person per page must be greater than zero!");
        }


        $model = new Model($this->conn);
        return (int) ceil($model->countPerson() / $limit);
    }
}
