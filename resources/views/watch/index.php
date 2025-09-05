<?php

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<script src="/js/loadPerson.js"></script>
<script src="/js/adPerson.js"></script>


<body>
  <nav>
    <ul>
      <li><a href="/posts">posts</a></li>
      <li><a href="/watch">watch</a></li>
    </ul>
  </nav>
  this is index page
  <form id="personForm" method="post" enctype="multipart/form-data">
    <div>
      <label for="name">имя</label>
      <input type="text" id="name" name="name">
    </div>
    <div>
      <label for="age">возраст</label>
      <input type="number" id="age" name="age" min="0" required>
    </div>
    <div>
      <label for="sex">пол</label>
      <input type="text" id="sex" name="sex" min="0" max="100" required>
    </div>
    <div id="info"></div>
    <button id="adBtn" type="button">сохранить</button>
  </form>

  <div>
    <label for="personName">Выберите имя:</label>
    <select id="personName">
      <option value="">Загрузка…</option>
    </select>
    <button id="loadBtn">Показать</button>

  </div>
  <div id="personCard" style="margin-top:12px; border:1px solid #ddd; padding:10px;">
    <b>Здесь появится информация…</b>
  </div>
</body>

</html>