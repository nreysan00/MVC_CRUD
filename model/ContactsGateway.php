<?php
require_once 'Database.php';

class ContactsGateway extends Database
{

    public function selectAll($order)
    {
        if (!isset($order)) {
            $order = 'isbn';
        }
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books ORDER BY $order ASC");
        $sql->execute();
        // $result = $sql->fetchAll(PDO::FETCH_ASSOC);

        $books = array();
        while ($obj = $sql->fetch(PDO::FETCH_OBJ)) {

            $books[] = $obj;
        }
        return $books;
    }

    public function selectById($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books WHERE id = ?");
        $sql->bindValue(1, $id);
        $sql->execute();
        $result = $sql->fetch(PDO::FETCH_OBJ);

        return $result;
    }

    public function insert($isbn, $title, $author, $publisher, $pages)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO books (isbn, title, author, publisher, pages) VALUES (?, ?, ?, ?, ?)");
        $result = $sql->execute(array($isbn, $title, $author, $publisher, $pages));
    }

    public function edit($isbn, $title, $author, $publisher, $pages, $id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("UPDATE books set isbn = ?, title = ?, author = ?, publisher = ?, pages = ? WHERE id = ? LIMIT 1");
        $result = $sql->execute(array($isbn, $title, $author, $publisher, $pages, $id));
    }

    public function delete($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $sql->execute(array($id));
    }
    //Funciones para limitar la vista a 10
    public function selectPaginated($limit, $offset, $order = null)
    {
        if (!isset($order) || empty($order)) {
            $order = 'isbn';
        }
        
        $pdo = Database::connect();
        
        $sql = $pdo->prepare(
            "SELECT * FROM books ORDER BY $order ASC LIMIT :limit OFFSET :offset"
        );
        
        $sql->bindParam(':limit', $limit, PDO::PARAM_INT);
        $sql->bindParam(':offset', $offset, PDO::PARAM_INT);
        $sql->execute();
        
        $books = array();
        while ($obj = $sql->fetch(PDO::FETCH_OBJ)) {
            $books[] = $obj;
        }
        return $books;
    }
    
    public function countAll()
    {
        $pdo = Database::connect();
        
        $sql = $pdo->prepare("SELECT COUNT(id) FROM books");
        $sql->execute();
        
        return (int) $sql->fetchColumn(); 
    }
}

?>
