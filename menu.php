<?php
// ==================== ДАННЫЕ СТУДЕНТА ====================
$student_surname = "Чуфаров";
$student_name = "Сергей";
$student_patronymic = "Борисович";
$student_group = "241-351";
$lab_number = "1";
$lab_title = "Простейшая программа на PHP";

$page_title = "$student_surname $student_name $student_patronymic, $student_group, ЛР №$lab_number: $lab_title - Меню";

// ==================== ДАННЫЕ ДЛЯ МЕНЮ ====================
$link1 = 'index.php';
$name1 = 'О нас';
$current_page1 = false;

$link2 = 'menu.php';
$name2 = 'Меню';
$current_page2 = true;

$link3 = 'delivery.php';
$name3 = 'Доставка';
$current_page3 = false;

// ==================== ДАННЫЕ ДЛЯ ТАБЛИЦЫ ====================
$dish1 = 'Куриный суп с лапшой';
$desc1 = 'Домашняя лапша, куриное филе, овощи, зелень';
$price1 = '150₽';

$dish2 = 'Борщ украинский';
$desc2 = 'Говядина, свекла, капуста, сметана, пампушка';
$price2 = '180₽';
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
        <section id="menu-full">
            <h2>Наше меню</h2>
            

            <h3>Полное меню</h3>
            
            <table>
                <thead>
                    <tr>
                        <th>Блюдо</th>
                        <th>Описание</th>
                        <th>Цена</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    echo '<tr>';
                    echo '<td>' . $dish1 . '</td>';
                    echo '<td>' . $desc1 . '</td>';
                    echo '<td>' . $price1 . '</td>';
                    echo '</tr>';
                    ?>
                    <tr>
                        <td><?php echo $dish2; ?></td>
                        <td><?php echo $desc2; ?></td>
                        <td><?php echo $price2; ?></td>
                    </tr>
                    <tr>
                        <td>Тыквенный суп-пюре</td>
                        <td>Тыква, сливки, семечки, гренки</td>
                        <td>160₽</td>
                    </tr>
                    <tr>
                        <td>Котлета по-киевски</td>
                        <td>Куриное филе с маслом, картофельное пюре</td>
                        <td>320₽</td>
                    </tr>
                    <tr>
                        <td>Говяжий стейк</td>
                        <td>Мраморная говядина, овощи гриль, соус</td>
                        <td>520₽</td>
                    </tr>
                    <tr>
                        <td>Стейк из лосося</td>
                        <td>Филе лосося, овощи гриль, лимон</td>
                        <td>450₽</td>
                    </tr>
                </tbody>
            </table>
            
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