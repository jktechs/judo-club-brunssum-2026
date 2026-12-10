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
            'judo-club' => get('judo-club'),
            'medical-remarks' => get('medical-remarks'),
            'avg-check' => get('avg-check'),
            'photo-check' => get('photo-check'),
            'honesty-check' => get('honesty-check')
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
            'postcode' => ['required', 'match' => '/^[0-9]{4}[a-zA-Z]{2}$/'],
            'city' => ['required'],
            'country' => ['required'],
            'street2' => [],
            'number2' => ['integer'],
            'postcode2' => ['match' => '/^[0-9]{4}[a-zA-Z]{2}$/'],
            'city2' => [],
            'country2' => [],
            'email' => ['required', 'email'],
            'email2' => ['email'],
            'phone-number' => ['required', 'tel'],
            'phone-number2' => ['tel'],
            'phone-number3' => ['tel'],
            'jbn-number' => [],
            'belt' => [],
            'judo-club' => [],
            'medical-remarks' => [],
            'avg-check' => ['required', 'match' => '/^1$/'],
            'photo-check' => ['match' => '/^1$/'],
            'honesty-check' => ['required', 'match' => '/^1$/']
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
            'judo-club' => '',
            'medical-remarks' => '',
            'avg-check' => '',
            'photo-check' => '',
            'honesty-check' => ''
        ];

        // some of the data is invalid
        if ($invalid = invalid($data, $rules, $messages)) {
            $alert = $invalid;

        } else {
            // the data is fine, let's send the email
            $data_mapping = [
                'first_name' => esc($data['first-name']),
                'initials' => esc($data['initials']),
                'last_name' => esc($data['last-name']),
                'birth_date' => esc($data['birth-date']),
                'gender' => esc($data['gender']),
                'nationality' => esc($data['nationality']),
                'street' => esc($data['street']),
                'number' => esc($data['number']),
                'postcode' => esc($data['postcode']),
                'city' => esc($data['city']),
                'country' => esc($data['country']),
                'street2' => esc($data['street2']),
                'number2' => esc($data['number2']),
                'postcode2' => esc($data['postcode2']),
                'city2' => esc($data['city2']),
                'country2' => esc($data['country2']),
                'email' => esc($data['email']),
                'email2' => esc($data['email2']),
                'phone_number' => esc($data['phone-number']),
                'phone_number2' => esc($data['phone-number2']),
                'phone_number3' => esc($data['phone-number3']),
                'jbn_number' => esc($data['jbn-number']),
                'belt' => esc($data['belt']),
                'judo_club' => esc($data['judo-club']),
                'medical_remarks' => esc($data['medical-remarks']),
                'avg_check' => esc($data['avg-check']),
                'photo_check' => esc($data['photo-check'] ?? '0'),
                'honesty_check' => esc($data['honesty-check'])
            ];
            try {
                $currentLanguage = $kirby->languageCode();
                $kirby->setCurrentLanguage('nl');
                $kirby->email([
                    'template' => 'registration',
                    'from'     => option("email.transport.username"),
                    'replyTo'  => $data['email'],
                    'to'       => option("email.transport.username"),
                    'subject'  => 'Judo Club Brunssum',
                    'data'     => $data_mapping
                ]);
                $kirby->setCurrentLanguage($currentLanguage);
                $kirby->email([
                    'template' => 'registration',
                    'from'     => option("email.transport.username"),
                    'replyTo'  => $data['email'],
                    'to'       => $data['email'],
                    'subject'  => 'Judo Club Brunssum',
                    'data'     => $data_mapping
                ]);
            } catch (Exception $error) {
                if (option('debug')):
                    $alert['error'] = 'The form could not be sent: <strong>' . $error->getMessage() . '</strong>';
                else:
                    $alert['error'] = 'The form could not be sent!';
                endif;
            } finally {
                $kirby->setCurrentLanguage($currentLanguage);
            }

            // no exception occurred, let's send a success message
            if (empty($alert) === true) {
                $success = t('registration_success');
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
