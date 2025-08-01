<?php
   class Book implements Iterator {
      private $properties = [];
      private $position = 0;
   
      public function __construct($title, $author, $year) {
         $this->properties['title'] = $title;
         $this->properties['author'] = $author;
         $this->properties['year'] = $year;
      }

      public function rewind(): void {
         $this->position = 0;
      }

      public function current() {
         return array_values($this->properties)[$this->position];
      }

      public function key() {
         return array_keys($this->properties)[$this->position];
      }

      public function next(): void {
         ++$this->position;
      }

      public function valid(): bool {
          return $this->position  ;
      }
    }    
// Output
// Following is the output of the above code − 
// title: PHP Basics  
// author: Jane Doe  
// year: 2024