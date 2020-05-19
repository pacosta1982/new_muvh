<?php

return [
    'admin-user' => [
        'title' => 'Users',

        'actions' => [
            'index' => 'Users',
            'create' => 'New User',
            'edit' => 'Edit :name',
            'edit_profile' => 'Edit Profile',
            'edit_password' => 'Edit Password',
        ],

        'columns' => [
            'id' => 'ID',
            'first_name' => 'First name',
            'last_name' => 'Last name',
            'email' => 'Email',
            'password' => 'Password',
            'password_repeat' => 'Password Confirmation',
            'activated' => 'Activated',
            'forbidden' => 'Forbidden',
            'language' => 'Language',
                
            //Belongs to many relations
            'roles' => 'Roles',
                
        ],
    ],

    'document-type' => [
        'title' => 'Document Types',

        'actions' => [
            'index' => 'Document Types',
            'create' => 'New Document Type',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'name' => 'Name',
            'enabled' => 'Enabled',
            'type' => 'Type',
            
        ],
    ],

    'applicant-document' => [
        'title' => 'Applicant Documents',

        'actions' => [
            'index' => 'Applicant Documents',
            'create' => 'New Applicant Document',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'applicant_id' => 'Applicant',
            'document_id' => 'Document',
            
        ],
    ],

    'construction-entity' => [
        'title' => 'Construction Entities',

        'actions' => [
            'index' => 'Construction Entities',
            'create' => 'New Construction Entity',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'name' => 'Name',
            
        ],
    ],

    'financial-entity' => [
        'title' => 'Financial Entities',

        'actions' => [
            'index' => 'Financial Entities',
            'create' => 'New Financial Entity',
            'edit' => 'Edit :name',
        ],

        'columns' => [
            'id' => 'ID',
            'name' => 'Name',
            
        ],
    ],

    // Do not delete me :) I'm used for auto-generation
];