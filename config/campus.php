<?php

return [
    'student_domains' => ['mahasiswa.upnvj.ac.id'],
    'staff_domains'   => ['upnvj.ac.id'],   
    'admin_emails'    => array_filter(array_map('trim', explode(',', strtolower(env('ADMIN_EMAILS', ''))))),
];