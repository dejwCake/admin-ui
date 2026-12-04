<?php

declare(strict_types=1);

return [
    'page_title_suffix' => 'Craftable',

    'operation' => [
        'succeeded' => 'Akcia prebehla úspešne',
        'failed' => 'Akcia sa nepodarila',
        'not_allowed' => 'Operácia nie je povolená',
        'admin_user_not_found' => 'Správca sa nenašiel',
        'impersonal_login' => 'Prihlásiť sa ako',
        'resend_activation' => 'Znova odoslať aktiváciu',
        'publish_now' => 'Publikovať',
        'unpublish_now' => 'Zrušiť publikovanie',
        'publish_later' => 'Publikovať neskôr',
        'will_be_published' => 'Položka bude publikovaná o',
        'confirm_publish_now' => 'Naozaj chcete publikovať položku teraz?',
        'confirm_unpublish_now' => 'Naozaj chcete zrušit publikovanie položky?',
        'confirm_delete' => 'Naozaj chcete zmazať túto položku?',
        'confirm_delete_title' => 'Zmazanie',
        'confirm_delete_text' => 'Naozaj chcete zmazať položku?',
        'confirm_delete_text_multiple' => 'Naozaj chcete zmazať :number zvolených položiek?',
        'confirm_force_delete_text' => 'Natrvalo zmazať položku? Nedá sa to vrátiť.',
        'confirm_force_delete_text_multiple' => 'Natrvalo zmazať :number zvolených položiek? Nedá sa to vrátiť.',
        'confirm_restore_title' => 'Obnovenie',
        'confirm_restore_text' => 'Naozaj chcete obnoviť položku?',
        'confirm_restore_text_multiple' => 'Naozaj chcete obnoviť :number zvolených položiek?',
        'not_restorable' => 'Položku nie je možné obnoviť, položka, ku ktorej patrí, je zmazaná.',
        'restore_skipped' => 'Neobnovené položky: :count, položka, ku ktorej patria, je zmazaná.',
        'restore_failed' => 'Položku nie je možné obnoviť, už existuje iná s rovnakou hodnotou.',
        'force_delete_failed' => 'Položku nie je možné natrvalo zmazať, odkazujú na ňu iné položky.',
    ],

    'dialogs' => [
        'duplicateDialog' => [
            'title' => 'Varovanie!',
            'text' => 'Naozaj chcete duplikovať túto položku?',
            'yes' => 'Áno, duplikovať.',
            'no' => 'Nie, zatvoriť.',
            'success_title' => 'Úspešne!',
            'success' => 'Položka úspešne duplikovaná.',
            'error_title' => 'Chyba!',
            'error' => 'Došlo k chybe.',
        ],
        'deleteDialog' => [
            'title' => 'Varovanie!',
            'text' => 'Naozaj chcete vymazať túto položku?',
            'yes' => 'Áno, vymazať.',
            'no' => 'Nie, zatvoriť.',
            'success_title' => 'Úspešne!',
            'success' => 'Položka úspešne odstránená.',
            'error_title' => 'Chyba!',
            'error' => 'Došlo k chybe.',
        ],
        'publishNowDialog' => [
            'title' => 'Varovanie!',
            'text' => 'Naozaj chcete publikovať túto položku?',
            'yes' => 'Áno, publikovať.',
            'no' => 'Nie, zatvoriť.',
            'success_title' => 'Úspešne!',
            'success' => 'Položka úspešne publikovaná.',
            'error_title' => 'Chyba!',
            'error' => 'Došlo k chybe.',
        ],
        'unpublishNowDialog' => [
            'title' => 'Varovanie!',
            'text' => 'Naozaj chcete zrušiť publikovanie tejto položky?',
            'yes' => 'Áno, zrušiť puklikovanie.',
            'no' => 'Nie, zatvoriť.',
            'success_title' => 'Úspešne!',
            'success' => 'Položka úspešne publikovaná.',
            'error_title' => 'Chyba!',
            'error' => 'Došlo k chybe.',
        ],
        'publishLaterDialog' => [
            'text' => 'Prosím vyberťe dátum kedy má byť pooložka publikovaná:',
            'yes' => 'Uložiť',
            'no' => 'Zatvoriť',
            'success_title' => 'Úspešne!',
            'success' => 'Položka bola úspešne uložená.',
            'error_title' => 'Chyba!',
            'error' => 'Došlo k chybe.',
        ],
    ],

    'btn' => [
        'save' => 'Uložiť',
        'cancel' => 'Zrušiť',
        'edit' => 'Upraviť',
        'delete' => 'Vymazať',
        'force_delete' => 'Vymazať natrvalo',
        'restore' => 'Obnoviť',
        'search' => 'Hľadať',
        'new' => 'Nový',
        'saved' => 'Uložené',
        'show' => 'Zobraziť',
        'back' => 'Späť',
    ],

    'index' => [
        'no_items' => 'Nenašli sa žiadne položky',
        'try_changing_items' => 'Skúste zmeniť filter alebo pridať novú',
        'try_changing_filters' => 'Skúste zmeniť filter',
        'try_changing_filters_or_add_new' => 'Skúste zmeniť filter alebo pridať novú',
    ],

    'listing' => [
        'selected_items' => 'Vybrané položky',
        'uncheck_all_items' => 'Odznačiť všetky položky',
        'check_all_items' => 'Označiť všetky položky',
        'show_deleted' => 'Zobraziť zmazané',
    ],

    'forms' => [
        'select_a_date' => 'Zvoľte dátum',
        'select_a_time' => 'Zvoľte čas',
        'select_date_and_time' => 'Zvoľte dátum a čas',
        'choose_translation_to_edit' => 'Zvoľte preklad na úpravu',
        'manage_translations' => 'Spravovať preklady',
        'more_can_be_managed' => '(:count možno spravovať)',
        'currently_editing_translation' => 'Práve upravujete :locale (základný) preklad',
        'hide' => 'Skryť preklady',
        'select_an_option' => 'Zvoľte možnosť',
        'select_options' => 'Zvoľte jednu alebo viac možností',
        'create_tag' => 'Stlačením Enter pridáte štítok',
        'publish' => 'Publikácia',
        'gallery' => 'Galéria',
        'history' => 'História',
        'created_by' => 'Vytvoril',
        'updated_by' => 'Aktualizoval',
        'created_on' => 'Vytvorené',
        'updated_on' => 'Aktualizované',
    ],

    'placeholder' => [
        'search' => 'Hľadať',
    ],

    'pagination' => [
        'overview' => 'Zobrazujú sa položky od :from do :to z celkom :total položiek.',
        'previous' => 'Predchádzajúca',
        'next' => 'Nasledujúca',
    ],

    'logo' => [
        'title' => 'Craftable',
    ],

    'profile_dropdown' => [
        'account' => 'Účet',
    ],

    'sidebar' => [
        'content' => 'Obsah',
        'settings' => 'Nastavenia',
    ],

    'media_uploader' => [
        'max_number_of_files' => '(max. počet súborov: :maxNumberOfFiles files)',
        'max_size_pre_file' => '(max. veľkosť súboru: :maxFileSize MB)',

        'private_title' => 'Súbory nie sú verejne dostupné.',
    ],

    'footer' => [
        // we leave this in english intentionally
        'powered_by' => 'Powered by',
    ],
];
