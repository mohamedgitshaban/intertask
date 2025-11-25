<?php
final class Response
{
    public static function ok($data, array $meta = []) { json(['data' => $data, 'meta' => $meta], 200); }
    public static function created($data) { json(['data' => $data], 201); }
    public static function bad($errors) { json(['errors' => $errors], 422); }
}
