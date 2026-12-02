<?php
return function($kirby, $pages, $page) {

    $alert = null;

    if ($kirby->request()->is('POST') && get('submit')) {

        // check the honeypot
        if (empty(get('website')) === false) {
            go($page->url());
        }

        $data = [
            'first-name' => get('first-name'),
            'initials' => get('initials'),
            'last-name' => get('last-name'),
            'birth-date' => get('birth-date'),
            'gender' => get('gender'),
            'nationality' => get('nationality'),
            'street' => get('street'),
            'number' => get('number'),
            'postcode' => get('postcode'),
            'city' => get('city'),
            'country' => get('country'),
            'street2' => get('street2'),
            'number2' => get('number2'),
            'postcode2' => get('postcode2'),
            'city2' => get('city2'),
            'country2' => get('country2'),
            'email' => get('email'),
            'email2' => get('email2'),
            'phone-number' => get('phone-number'),
            'phone-number2' => get('phone-number2'),
            'phone-number3' => get('phone-number3'),
            'jbn-number' => get('jbn-number'),
            'belt' => get('belt'),
            'judo-club' => get('judo-club')
        ];

        $rules = [
            'first-name' => ['required'],
            'initials' => ['required'],
            'last-name' => ['required'],
            'birth-date' => ['required'],
            'gender' => ['required'],
            'nationality' => ['required'],
            'street' => ['required'],
            'number' => ['required', 'integer'],
            'postcode' => ['required', 'match' => '[0-9]{4}[a-zA-Z]{2}'],
            'city' => ['required'],
            'country' => ['required'],
            'street2' => [],
            'number2' => ['integer'],
            'postcode2' => ['match' => '[0-9]{4}[a-zA-Z]{2}'],
            'city2' => [],
            'country2' => [],
            'email' => ['required', 'email'],
            'email2' => ['email'],
            'phone-number' => ['required', 'tel'],
            'phone-number2' => ['tel'],
            'phone-number3' => ['tel'],
            'jbn-number' => [],
            'belt' => [],
            'judo-club' => []
        ];

        $messages = [
            'first-name' => '',
            'initials' => '',
            'last-name' => '',
            'birth-date' => '',
            'gender' => '',
            'nationality' => '',
            'street' => '',
            'number' => '',
            'postcode' => '',
            'city' => '',
            'country' => '',
            'street2' => '',
            'number2' => '',
            'postcode2' => '',
            'city2' => '',
            'country2' => '',
            'email' => '',
            'email2' => '',
            'phone-number' => '',
            'phone-number2' => '',
            'phone-number3' => '',
            'jbn-number' => '',
            'belt' => '',
            'judo-club' => ''
        ];

        // some of the data is invalid
        if ($invalid = invalid($data, $rules, $messages)) {
            $alert = $invalid;

        } else {
            // the data is fine, let's send the email
            try {
                // $kirby->email([
                //     'template' => 'email',
                //     'from'     => 'yourcontactform@yourcompany.com',
                //     'replyTo'  => $data['email'],
                //     'to'       => 'you@yourcompany.com',
                //     'subject'  => esc($data['name']) . ' sent you a message from your contact form',
                //     'data'     => [
                //         'text'   => esc($data['text']),
                //         'sender' => esc($data['name'])
                //     ]
                // ]);

            } catch (Exception $error) {
                if (option('debug')):
                    $alert['error'] = 'The form could not be sent: <strong>' . $error->getMessage() . '</strong>';
                else:
                    $alert['error'] = 'The form could not be sent!';
                endif;
            }

            // no exception occurred, let's send a success message
            if (empty($alert) === true) {
                $success = 'Your message has been sent, thank you. We will get back to you soon!';
                $data = [];
            }
        }
    }

    return [
        'alert'   => $alert,
        'data'    => $data ?? false,
        'success' => $success ?? false
    ];
};
