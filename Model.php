<?php

namespace baitap;

use DateTime;
use InvalidArgumentException;
use JsonSerializable;
use mysqli;
use RuntimeException;
use Throwable;

class Model implements JsonSerializable
{
    private ?int $id = null;
    private string $name;
    private int $gender;
    private DateTime $dob;

    private mysqli $conn;

    public function __construct(
        mysqli  $conn,
        ?int    $id = null,
        string  $name = "Unknown",
        int|string  $gender = 1,
        ?string $dob = null
    )
    {
        $this->conn = $conn;

        if ($id !== null) {
            $this->setId($id);
        }
        $this->setName($name);
        $this->setGender($gender);
        $this->setDob($dob ?? "2000-01-01");
    }

    // ---------- to Json ----------
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->getId(),
            'name' => $this->getName(),
            'gender' => $this->getGender(),
            'dob' => $this->getDobString(),
        ];
    }

    // ---------- GETTER ----------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getGender(): string
    {
        if ($this->gender == 1) {
            return 'Male';
        }
        return 'Female';
    }

    public function getDob(): DateTime
    {
        return $this->dob;
    }

    public function getDobString(string $format = "Y-m-d"): string
    {
        return $this->dob->format($format);
    }

    // ---------- SETTER ----------
    private function setId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("Invalid ID");
        }
        $this->id = $id;
    }

    public function setName(string $name): void
    {
        if (trim($name) === "") {
            throw new InvalidArgumentException("Name cannot be empty");
        }
        $this->name = $name;
    }

    public function setGender(string|int $gender): void
    {
        if ($gender === "Male" || $gender === 1 || $gender === "1") {
            $this->gender = 1;
        } elseif ($gender === "Female" || $gender === 0 || $gender === "0") {
            $this->gender = 0;
        } else {
            throw new InvalidArgumentException("Gender must be 'Male'/'Female' or 0/1");
        }
    }

    public function setDob(string $dob): void
    {
        $d = DateTime::createFromFormat("Y-m-d", $dob);
        if (!$d || $d->format("Y-m-d") !== $dob) {
            throw new InvalidArgumentException("Invalid date format, must be Y-m-d");
        }
        $this->dob = $d;
    }

    // ---------- CRUD ----------
    public function findAll(int $offset, int $limit): array
    {
        try {
            $stmt = $this->conn->prepare('SELECT * FROM person LIMIT ? OFFSET ?');
            $stmt->bind_param('ii', $limit, $offset);
            $stmt->execute();
            $result = $stmt->get_result();

            $persons = [];
            while ($row = $result->fetch_assoc()) {
                $persons[] = new Model(
                    $this->conn,
                    (int)$row['id'],
                    $row['name'],
                    (int)$row['gender'],
                    $row['dob']
                );
            }

            return $persons;
        } catch (Throwable $e) {
            throw new RuntimeException("Database error in findAll: " . $e->getMessage(), 0, $e);
        }
    }

    public function findById(int $id): ?Model
    {
        try {
            $stmt = $this->conn->prepare('SELECT * FROM person WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();

            if (!$row) {
                return null;
            }

            return new Model(
                $this->conn,
                (int)$row['id'],
                $row['name'],
                (int)$row['gender'],
                $row['dob']
            );
        } catch (Throwable $e) {
            throw new RuntimeException("Database error in findById: " . $e->getMessage(), 0, $e);
        }
    }

    public function create(): ?Model
    {
        if ($this->id !== null) {
            throw new RuntimeException("Cannot create person that already has an ID");
        }

        try {
            $stmt = $this->conn->prepare(
                'INSERT INTO person (name, gender, dob) VALUES (?, ?, ?)'
            );
            $name = $this->name;
            $gender = $this->gender;
            $dob = $this->getDobString();

            $stmt->bind_param('sis', $name, $gender, $dob);

            if ($stmt->execute()) {
                $this->id = $this->conn->insert_id;
                return $this;
            }

            return null;
        } catch (Throwable $e) {
            throw new RuntimeException("Database error in create: " . $e->getMessage(), 0, $e);
        }
    }

    public function update(): ?bool
    {
        if ($this->id === null) {
            throw new RuntimeException("Cannot update person without ID");
        }

        try {
            $stmt = $this->conn->prepare(
                'UPDATE person SET name = ?, gender = ?, dob = ? WHERE id = ?'
            );
            $name = $this->name;
            $gender = $this->gender;
            $dob = $this->getDobString();
            $id = $this->id;

            $stmt->bind_param('sisi', $name, $gender, $dob, $id);

            $stmt->execute();
            return $stmt->affected_rows > 0;
        } catch (Throwable $e) {
            throw new RuntimeException("Database error in update: " . $e->getMessage(), 0, $e);
        }
    }

    public function delete(): bool
    {
        if ($this->id === null) {
            throw new RuntimeException("Cannot delete person without ID");
        }

        try {
            $stmt = $this->conn->prepare('DELETE FROM person WHERE id = ?');
            $id = $this->id;
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $deleted = $stmt->affected_rows > 0;
            if ($deleted) {
                $this->id = null;
            }
            return $deleted;
        } catch (Throwable $e) {
            throw new RuntimeException("Database error in delete: " . $e->getMessage(), 0, $e);
        }
    }

    public function countPerson(): int
    {
        $result = $this->conn->query('SELECT COUNT(*) AS total FROM person');
        if (!$result) {
            throw new RuntimeException("Database error: " . $this->conn->error);
        }

        $row = $result->fetch_assoc();
        return isset($row['total']) ? (int)$row['total'] : 0;
    }
}