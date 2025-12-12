<?php

require_once __DIR__ . '/StudentDAO.php';

class Auth
{
    public function generateLoginToken(): string
    {
        // バイト文字列を取得する
        $bytes = random_bytes(16);
        // 16進数に変換する
        $hex = bin2hex($bytes);

        return $hex;
    }

    public function login(string $studentNumber, string $password): ?Student
    {
        $studentDAO = new StudentDAO();
        $student = $studentDAO->getByNumber($studentNumber);

        if (!is_null($student) && password_verify($password, $student->password)) {
            return $student;
        }

        return null;
    }

    public function getLoggedInStudent(): ?Student
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $studentNumber = $_SESSION['studentNumber'] ?? null;
        $student = null;
        $studentDAO = new StudentDAO();

        if (!is_null($studentNumber)) {
            // セッションにstudentNumberがある場合
            $student = $studentDAO->getByNumber($studentNumber);
        } else {
            // セッションがない場合はcookieを使う
            $loginToken = $_COOKIE['loginToken'] ?? null;

            if (is_null($loginToken)) {
                return null;
            }

            $student = $studentDAO->getByLoginToken($loginToken);

            if (is_null($student)) {
                return null;
            }

            $studentNumber = $student->number;
            $_SESSION['studentNumber'] = $studentNumber;
        }

        return $student;
    }
}
