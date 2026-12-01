<?php
$settings['display'] = 'vertical';
$settings['fields'] = array(
    'title_1' => array(
        'caption' => 'Название топлива',
        'type' => 'text'
    ),
    'title_1_1' => array(
        'caption' => 'Цена',
        'type' => 'text'
    ),
    'title_1_2' => array(
        'caption' => 'Объем',
        'type' => 'text'
    )
);
$settings['templates'] = array(
    'outerTpl' => '<div class="offer_item flex column">
    <div class="offer_row_header flex between">
    <div class="row_header_1">Наименование</div><div class="row_header_2">Цена за тонну</div><div class="row_header_3">Код</div></div>
    [+wrapper+]</div>',
    'rowTpl' => '<div class="offer_row flex between">
    <div class="offer_row_1">[+title_1+]</div><div class="offer_row_2">[+title_1_1+]</div><div class="offer_row_3">[+title_1_2+]</div></div>'
);
$settings['configuration'] = array(
    'enablePaste' => true,
    'enableClear' => true,
    'csvseparator' => ','
);
