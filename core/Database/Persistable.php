<?php
namespace Core\Database;

interface Persistable
{
    public function save(): void;
    public function delete(): void;
}
