<?php

return [

    [
        'label' => 'Dashboard',
        'route' => 'dashboard',
        'active' => 'dashboard',
    ],

    [
        'label' => 'Classrooms',
        'route' => 'classrooms.index',
        'active' => 'classrooms.*',
    ],

    [
        'label' => 'Teachers',
        'route' => 'teachers.index',
        'active' => 'teachers.*',
    ],

    [
        'label' => 'Students',
        'route' => 'students.index',
        'active' => 'students.*',
    ],

];