<?php

class Person{
    
    // di bawah ini adalah property
    public string $name;
    public string $address;

    // di bawah ini adalah method
    // penambahan penggunaan keyword this
    public function sayHello(string $name){
        echo "Halo : $name,"."alamat di: ". $this->address;
    }

    // construct adalah function yang dipanggil pertama kali oleh sebuah object class
    public function __construct(){
        echo "mahasiswa unhaz " ;

    // destruct adalah function yang dipanggil terakhir kali oleh sebuah object class
    public function __destruct(){
        echo "teknk " ;
    }
}

// instansiasi/ instance sebuah object dari kelas Person

$mahasiswa = new Person();
$mahasiswa->address = "armi";
$mahasiswa->sayHello("sikur");