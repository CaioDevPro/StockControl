<?php
class HomeController
{
    public function index()
    {
        include __DIR__ . '/../views/home/index.php';
    }

    public function sobre()
    {
        include __DIR__ . '/../views/home/sobre.php';
    }
}
