<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8"><title>フォーム入力</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>フォーム入力</h1><br>
　   <form action="conform.php" method="post">
　   <label for="name">名前:</label><br>
     <input type="text" name="name" id="name"><br><br>
     <label for="age">年齢:</label><br>
     <input type="text" name="age" id="age"><br><br>
     <label for="number">電話番号:</label><br>
     <input type="text" name="number" id="number"><br><br>
     <label for="email">メールアドレス:</label><br>
     <input type="email" name="email" id="email"><br><br>
     <label for="address">住所:</label><br>
     <input type="text" name="address" id="address"><br><br>
     <label for="question">質問:</label><br>
     <input type="text" name="question" id="question"><br><br>
     <label for="gender">性別:</label><br>
     <select name="gender" id="gender">
       <option value="male">男性</option>
       <option value="female">女性</option>
     </select><br>
     <input type="submit" value="送信"><br>
     </form>
</body>
</html>