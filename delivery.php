<?php
// ==================== ДАННЫЕ СТУДЕНТА ====================
$student_surname = "Чуфаров";
$student_name = "Сергей";
$student_patronymic = "Борисович";
$student_group = "241-351";
$lab_number = "1";
$lab_title = "Простейшая программа на PHP";

$page_title = "$student_surname $student_name $student_patronymic, $student_group, ЛР №$lab_number: $lab_title - Доставка";

// ==================== ДАННЫЕ ДЛЯ МЕНЮ ====================
$link1 = 'index.php';
$name1 = 'О нас';
$current_page1 = false;

$link2 = 'menu.php';
$name2 = 'Меню';
$current_page2 = false;

$link3 = 'delivery.php';
$name3 = 'Доставка';
$current_page3 = true;

// ==================== ДАННЫЕ ДЛЯ ТАБЛИЦЫ ====================
$zone1 = 'Центр';
$time1 = '30 минут';
$cost1 = 'Бесплатно';

$zone2 = 'Север';
$time2 = '35-40 минут';
$cost2 = 'Бесплатно от 700₽';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <h1 class="logo">Московский Обед</h1>
            <nav>
                <a href="<?php echo $link1; ?>" <?php if($current_page1) echo 'class="selected_menu"'; ?>><?php echo $name1; ?></a>
                <a href="<?php echo $link2; ?>" <?php if($current_page2) echo 'class="selected_menu"'; ?>><?php echo $name2; ?></a>
                <a href="<?php echo $link3; ?>" <?php if($current_page3) echo 'class="selected_menu"'; ?>><?php echo $name3; ?></a>
            </nav>
        </div>
    </header>

    <main>
        <section id="delivery-info">
            <h2>Доставка и оплата</h2>
            
            <h3>Условия доставки</h3>
            <ul class="delivery-list">
                <li><strong>Время работы:</strong> ежедневно с 9:00 до 21:00</li>
                <li><strong>Время доставки:</strong> от 30 минут</li>
                <li><strong>Минимальный заказ:</strong> от 300₽</li>
                <li><strong>Бесплатная доставка:</strong> при заказе от 700₽</li>
                <li><strong>Самовывоз:</strong> бесплатно (с 9:00 до 20:00)</li>
            </ul>
            
            <h3>Зоны доставки</h3>
            <table>
                <thead>
                    <tr>
                        <th>Район</th>
                        <th>Время доставки</th>
                        <th>Стоимость</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    echo '<tr>';
                    echo '<td>' . $zone1 . '</td>';
                    echo '<td>' . $time1 . '</td>';
                    echo '<td>' . $cost1 . '</td>';
                    echo '</tr>';
                    ?>
                    <tr>
                        <td><?php echo $zone2; ?></td>
                        <td><?php echo $time2; ?></td>
                        <td><?php echo $cost2; ?></td>
                    </tr>
                    <tr>
                        <td>Юг</td>
                        <td>40-45 минут</td>
                        <td>Бесплатно от 700₽</td>
                    </tr>
                    <tr>
                        <td>Восток</td>
                        <td>35-40 минут</td>
                        <td>Бесплатно от 700₽</td>
                    </tr>
                    <tr>
                        <td>Запад</td>
                        <td>40-45 минут</td>
                        <td>Бесплатно от 700₽</td>
                    </tr>
                </tbody>
            </table>
            
            
            <h3>Способы оплаты</h3>
            <ul class="payment-list">
                <li>Наличными курьеру</li>
                <li>Банковской картой курьеру</li>
                <li>Онлайн на сайте</li>
                <li>Безналичный расчёт для юрлиц</li>
            </ul>
            

        </section>
    </main>

    <footer id="contacts">
        <div class="footer-container">
            <div class="footer-contacts">
                <p>Телефон: <a href="tel:+79990001122">+7 (999) 000-11-22</a></p>
                <p>Email: <a href="mailto:info@mosobed.ru">info@mosobed.ru</a></p>
            </div>
            <div class="footer-copyright">
                <p>© 2025 Московский Обед</p>
                   <p class="generated-date">Сформировано <?php 
                    date_default_timezone_set('Europe/Moscow');
                    echo date('d.m.Y в H:i:s'); 
                ?></p>
            </div>
        </div>
    </footer>
</body>
</html>