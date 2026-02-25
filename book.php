<?php
class Book {
    public string $title;
    public string $author;
    public int $year;
    public bool $isAvailable;

    public function __construct(string $title, string $author, int $year) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->isAvailable = true;  
    }

    public function borrow(): void {
        if ($this->isAvailable) {
            $this->isAvailable = false;
            echo "You have borrowed '{$this->title}' by {$this->author}.<br>";
        } else {
            echo "Sorry, '{$this->title}' is currently not available.<br><br>";
        }
    } 

    public function returnBook(): void {
       $this->isAvailable = true;
        echo "You have returned<br>Title:{$this->title}<br>Author: {$this->author}.<br><br>";
    }

    public function displayInfo(): void {
       $status = $this->isAvailable ? "Available" : "Not Available";
        echo "Title: {$this->title}.<br>";
        echo "Author: {$this->author}.<br>";
        echo "Year: {$this->year}.<br>";
        echo "Status: {$status}.<br><br>";
    }
}

$book = new Book("To Kill a Mockingbird", "Harper Lee", 1960);
$book->displayInfo();
$book->borrow();
$book->displayInfo();
$book->returnBook();
        
    