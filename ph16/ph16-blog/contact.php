<?php

require_once __DIR__ . '/classes/Contact.php';
require_once __DIR__ . '/classes/ContactDAO.php';

if (isset($_POST['submit-button'])) {
    $contact = new Contact();
    $contact->name = $_POST['name'];
    $contact->email = $_POST['email'];
    $contact->body = $_POST['body'];
    $contactDAO = new ContactDAO();
    $contactDAO->save($contact);
    echo 'お問い合わせありがとうございます';
}

require_once __DIR__ . '/includes/header.php'; // <--- 新增

?>
<html>
    <body>
        <h1>お問い合わせ</h1>
        <form action="./contact.php" method="post">
            <div>
                名前<br>
                <input type="text" name="name">
            </div>
            <div>
                メールアドレス<br>
                <input type="email" name="email">
            </div>
            <div>
                お問い合わせ内容<br>
                <textarea name="body"></textarea>
            </div>
            <div>
                <input type="submit" name="submit-button">
            </div>
        </form>
    </body>
</html>

<?php
// フッターをインクルード
require_once __DIR__ . '/includes/footer.php'; // <--- 新增
?>
