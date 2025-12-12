<html>

<body>
    <h1>ケーキ屋さん</h1>
    <form action="order.php"method="POST">
        <div>
            サイズ:<br>
            <input type="radio" name="size" value="S">S（1500円）<br>
            <input type="radio" name="size" value="M">M（2000円）<br>
            <input type="radio" name="size" value="L">L（2500円）
        </div>
        <div>
            トッピング:<br>
            <input type="checkbox" name="toppings[]" value="メッセージプレート">メッセージプレート（500円）<br>
            <input type="checkbox" name="toppings[]" value="チョコレート">チョコレート（300円）<br>
            <input type="checkbox" name="toppings[]" value="いちご増量">いちご増量（200円）
        </div>
        <div>
            お届け先:
            <select name="prefecture">
                <option value="北海道">北海道</option>
                <option value="青森県">青森県</option>
                <option value="秋田県">秋田県</option>
            </select>
            <div>
                3000円以上で送料無料<br>
                通常送料500円<br>
                北海道・沖縄は800円
            </div>
        </div>
        <input type="submit" value="金額を確認する">
    </form>
</body>

</html>
