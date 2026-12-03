<?php

// Les illustrations par catégorie utilisent des photos de produits représentatifs.
// Source Vigilus : visuels du site institutionnel public, avec validation avant diffusion.
// Source Unsplash : photos gratuites sous licence Unsplash, à valider avant publication.
$own = 'https://www.groupevigilus.com/media/site/group/';

return [
    'category_images' => [
        'cameras-ip' => [
            'label' => 'Caméras IP',
            'source' => 'DH-IPC-HDBW2849E-S-IL — https://www.dahuasecurity.com/uk/products/network-products/network-cameras/WizSense-Series/2-Series/Smart-Dual-Illuminators/IPC-HDBW2849E-S-IL',
        ],
        'cameras-hdcvi' => [
            'label' => 'Caméras HDCVI',
            'source' => 'DH-HAC-HFW1219SLP-IL-A-PRO — https://www.snapshot-eg.com/shop/dh-hac-hfw1219slp-il-a-pro-dahua-2mp-wizcolor-lite-hdcvi-fixed-focal-bullet-camera-6383',
        ],
        'enregistreurs-nvr' => [
            'label' => 'Enregistreurs NVR',
            'source' => 'DHI-NVR4216-4KS3-L — https://www.dahuasecurity.com/products/network-products/network-recorders/lite-series/nvr4-series/nvr4216-4ks3-l',
        ],
        'enregistreurs-xvr' => [
            'label' => 'Enregistreurs XVR',
            'source' => 'DH-XVR1B04-I/T — https://www.dahuasecurity.com/products/hdcvi-products/hdcvi-recorders/cooper-i-series/xvr1b04-i/t',
        ],
        'kits-videosurveillance' => [
            'label' => 'Kits vidéosurveillance',
            'source' => 'https://www.dahuasecurity.com/sa/products/All-Products/Discontinued-Products/Kits/KIT/XVR1B04-I-SSD%28512G%29/2-B1A21N-U-0360B/2-T1A21N-U-0360B',
        ],
        'controle-dacces' => [
            'label' => 'Contrôle d’accès',
            'source' => 'DHI-ASI6213S-PW-E1 — BOQ fourni, feuille Data Sheet, image ancrée à la ligne 61',
        ],
        'interphonie' => [
            'label' => 'Interphonie',
            'source' => 'DHI-KTW02 — https://www.dahuasecurity.com/la/products/Video-Intercoms/IP-Series/KIT/IP-KIT/KTW02',
        ],
        'alarmes' => [
            'label' => 'Alarmes',
            'source' => 'DHI-ARA13-W2(868) — https://www.dahuasecurity.com/products/Alarms/Wireless-Alarm/Accessories/ARA13-W2%28868%29 · DHI-ARD1233-W2(868) — BOQ fourni, feuille Data Sheet, image ancrée à la ligne 73',
        ],
        'reseaux-poe' => [
            'label' => 'Réseaux & PoE',
            'source' => 'DH-CS4006-4GT-60 — https://www.dahuasecurity.com/uk/products/Transmission/Cloud-Managed-Switches/CS4006-4GT-60',
        ],
        'stockage-accessoires' => [
            'label' => 'Stockage & accessoires',
            'source' => 'DHI-TF-C100/128GB — https://www.dahuasecurity.com/products/memory/memory-card/c100-microsd-card/tf-c100/128gb · DH-PFM800-4K — https://www.dahuasecurity.com/products/discontinued-products/accessories/pfm800-4k',
        ],
        'cameras-wi-fi' => [
            'label' => 'Caméras Wi-Fi',
            'source' => 'DH-H3I — https://www.dahuasecurity.com/products/wireless-products/indoor-cameras/hero-series/hero-h3i',
        ],
        'ecrans-professionnels' => [
            'label' => 'Écrans professionnels',
            'source' => 'DHI-LPH86-MC470-C-S3 — https://www.dahuasecurity.com/products/interactive-whiteboards/business-series/mc470-c-series/lph86-mc470-c-s3%3Ds2',
        ],
        'detection-incendie' => [
            'label' => 'Détection incendie',
            'source' => 'DHI-HY-SA20A — https://www.dahuasecurity.com/be/products/fire-alarm/residential-fire-alarm-products/smoke-alarms/hy-sa20a · DHI-HY-MCP15A-R8 — https://www.dahuasecurity.com/products/fire-alarm/residential-fire-alarm-products/others/hy-mcp15a-r8',
        ],
    ],
    'category_rules' => [
        [
            'matches' => ['camera', 'cctv', 'surveillance', 'bullet', 'dome', 'ptz'],
            'visual' => [
                'url' => 'https://www.groupevigilus.com/media/services/videosurveillance.jpg',
                'source' => 'Vigilus Groupe SA — site institutionnel /media/services/videosurveillance.jpg',
                'label' => 'Caméras de surveillance',
            ],
        ],
        [
            'matches' => ['nvr', 'dvr', 'enregistreur', 'stockage', 'disque', 'record'],
            'visual' => [
                'url' => 'https://images.unsplash.com/photo-1695668548342-c0c1ad479aee?w=900&q=82&fit=crop',
                'source' => 'Unsplash — Kevin Ache, photo-1695668548342-c0c1ad479aee',
                'label' => 'Infrastructure d’enregistrement et réseau',
            ],
        ],
        [
            'matches' => ['acces', 'badge', 'biometr', 'interph', 'porte', 'portier'],
            'visual' => [
                'url' => 'https://images.unsplash.com/photo-1754494977436-a5c202306fe4?w=900&q=82&fit=crop',
                'source' => 'Unsplash — Jakub Żerdzicki, photo-1754494977436-a5c202306fe4, lecteur de badge',
                'label' => 'Contrôle d’accès professionnel',
            ],
        ],
        [
            'matches' => ['alarme', 'sirene', 'detect', 'intrusion', 'capteur'],
            'visual' => [
                'url' => $own.'electronic.jpg',
                'source' => 'Vigilus Groupe SA — site institutionnel /media/site/group/electronic.jpg',
                'label' => 'Dispositifs d’alarme',
            ],
        ],
        [
            'matches' => ['kit', 'pack', 'solution complete'],
            'visual' => [
                'url' => 'https://www.groupevigilus.com/media/services/videosurveillance.jpg',
                'source' => 'Vigilus Groupe SA — site institutionnel /media/services/videosurveillance.jpg',
                'label' => 'Ensemble d’équipements de vidéosurveillance',
            ],
        ],
        [
            'matches' => ['reseau', 'switch', 'informatique', 'poe', 'cable', 'routeur'],
            'visual' => [
                'url' => 'https://images.unsplash.com/photo-1695668548342-c0c1ad479aee?w=900&q=82&fit=crop',
                'source' => 'Unsplash — Kevin Ache, infrastructure réseau',
                'label' => 'Équipements de réseau',
            ],
        ],
        [
            'matches' => ['barriere', 'vehicule', 'parking'],
            'visual' => [
                'url' => 'https://images.unsplash.com/photo-1754494977436-a5c202306fe4?w=900&q=82&fit=crop',
                'source' => 'Unsplash — Jakub Żerdzicki, photo-1754494977436-a5c202306fe4, lecteur de badge',
                'label' => 'Système de barrière et gestion des accès',
            ],
        ],
    ],
    'default_category' => [
        'url' => 'https://www.groupevigilus.com/media/services/videosurveillance.jpg',
        'source' => 'Vigilus Groupe SA — site institutionnel /media/services/videosurveillance.jpg',
        'label' => 'Équipements professionnels de sécurité électronique',
    ],
];
