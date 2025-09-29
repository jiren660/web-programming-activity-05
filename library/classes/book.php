<?php
require_once "database.php";

class Book {
    public $id = "";
    public $title = "";
    public $author = "";
    public $genre = "";
    public $pubyear = "";

    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    // add new book
    public function addBook() {
        $sql = "INSERT INTO book (title, author, genre, pubyear) 
                VALUES (:title, :author, :genre, :pubyear)";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":pubyear", $this->pubyear);

        return $query->execute();
    }

    // view books (with optional search & filter)
    public function viewBook($keyword = "", $genre = "") {
        $sql = "SELECT * FROM book WHERE 1";

        if (!empty($keyword)) {
            $sql .= " AND title LIKE CONCAT('%', :search, '%')";
        }
        if (!empty($genre)) {
            $sql .= " AND genre = :genre";
        }

        $sql .= " ORDER BY title ASC";

        $query = $this->db->connect()->prepare($sql);

        if (!empty($keyword)) {
            $query->bindParam(":search", $keyword);
        }
        if (!empty($genre)) {
            $query->bindParam(":genre", $genre);
        }

        if ($query->execute()) {
            return $query->fetchAll();
        } else {
            return null;
        }
    }

    // check if book already exists
    public function isBookExist($title) {
        $sql = "SELECT count(*) as total FROM book WHERE title = :title";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $title);

        if ($query->execute()) {
            $record = $query->fetch();
            return $record["total"] > 0;
        }
        return false;
    }

    // get single book by ID (for editing)
    public function getBookById($id) {
        $sql = "SELECT * FROM book WHERE id = :id LIMIT 1";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":id", $id);
        if ($query->execute()) {
            return $query->fetch();
        }
        return null;
    }

    // update book
public function updateBook($id) {
    $sql = "UPDATE book 
            SET title = :title, author = :author, genre = :genre, pubyear = :pubyear 
            WHERE id = :id";
    $query = $this->db->connect()->prepare($sql);

    $query->bindParam(":title", $this->title);
    $query->bindParam(":author", $this->author);
    $query->bindParam(":genre", $this->genre);
    $query->bindParam(":pubyear", $this->pubyear);
    $query->bindParam(":id", $id);

    return $query->execute();
}


    // delete book
public function deleteBook($id) {
    $sql = "DELETE FROM book WHERE id = :id";
    $query = $this->db->connect()->prepare($sql);
    $query->bindParam(":id", $id);
    return $query->execute();
}

}
