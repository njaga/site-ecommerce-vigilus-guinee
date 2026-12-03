<?php

return [
    'banques-finance' => [
        'name' => 'Banques et institutions financières',
        'image' => 'images/secteurs/banque.webp',
        'summary' => 'Sécuriser les zones d’accueil, les accès du personnel et les locaux sensibles.',
        'priorities' => [
            'Couvrir les entrées et les espaces de circulation avec un enregistrement adapté aux besoins du site.',
            'Définir les zones réservées et les droits d’accès associés.',
            'Prévoir la sécurité du local technique et la disponibilité des équipements.',
        ],
        'categories' => ['cameras-ip', 'enregistreurs-nvr', 'controle-dacces'],
    ],
    'entreprises-bureaux' => [
        'name' => 'Entreprises et bureaux',
        'image' => 'images/secteurs/bureaux.webp',
        'summary' => 'Organiser les accès des équipes, des visiteurs et des prestataires.',
        'priorities' => [
            'Séparer les accès visiteurs et personnel selon les zones.',
            'Identifier les entrées et les circulations qui nécessitent une couverture vidéo.',
            'Relier les équipements au réseau existant et prévoir les extensions.',
        ],
        'categories' => ['controle-dacces', 'interphonie', 'reseaux-poe'],
    ],
    'commerces' => [
        'name' => 'Commerces et grande distribution',
        'image' => 'images/secteurs/commerce.webp',
        'summary' => 'Surveiller les points de vente, les réserves et les accès de livraison.',
        'priorities' => [
            'Adapter la couverture des caisses et des zones de réception au plan du magasin.',
            'Mettre en place un accès réservé au personnel dans les réserves.',
            'Prévoir une alarme pour les périodes de fermeture.',
        ],
        'categories' => ['cameras-hdcvi', 'enregistreurs-xvr', 'alarmes'],
    ],
    'hotellerie' => [
        'name' => 'Hôtellerie',
        'image' => 'images/secteurs/hotel.webp',
        'summary' => 'Accueillir les clients tout en sécurisant les espaces communs et techniques.',
        'priorities' => [
            'Privilégier les entrées, parkings et espaces communs pour la vidéosurveillance.',
            'Gérer les zones de service et les accès du personnel.',
            'Étudier la détection incendie selon l’usage des espaces.',
        ],
        'categories' => ['cameras-ip', 'controle-dacces', 'detection-incendie'],
    ],
    'industrie-logistique' => [
        'name' => 'Industrie et logistique',
        'image' => 'images/secteurs/industrie.webp',
        'summary' => 'Couvrir les périmètres, les quais et les zones de stockage.',
        'priorities' => [
            'Repérer les points à couvrir sur les quais et les voies de circulation.',
            'Dimensionner les liaisons réseau selon les distances et l’environnement.',
            'Distinguer les besoins de détection incendie des différentes zones.',
        ],
        'categories' => ['cameras-ip', 'reseaux-poe', 'detection-incendie'],
    ],
    'administrations' => [
        'name' => 'Administrations et établissements publics',
        'image' => 'images/secteurs/administration.webp',
        'summary' => 'Gérer l’accueil du public et protéger les espaces à accès réservé.',
        'priorities' => [
            'Organiser l’accueil et l’orientation des visiteurs.',
            'Sécuriser les archives et les locaux techniques avec des accès réservés.',
            'Définir les conditions de consultation des enregistrements.',
        ],
        'categories' => ['interphonie', 'controle-dacces', 'enregistreurs-nvr'],
    ],
    'education' => [
        'name' => 'Éducation et campus',
        'image' => 'images/secteurs/education.webp',
        'summary' => 'Sécuriser les entrées, les circulations et les zones techniques.',
        'priorities' => [
            'Identifier les accès à surveiller aux heures d’entrée et de sortie.',
            'Adapter les caméras aux circulations et aux espaces extérieurs.',
            'Réserver les accès aux locaux techniques et administratifs.',
        ],
        'categories' => ['cameras-ip', 'controle-dacces', 'reseaux-poe'],
    ],
    'sante' => [
        'name' => 'Établissements de santé',
        'image' => 'images/secteurs/sante.webp',
        'summary' => 'Protéger les locaux sensibles et faciliter l’accueil sur site.',
        'priorities' => [
            'Prioriser les entrées, les circulations et les zones de livraison.',
            'Limiter l’accès aux locaux techniques et aux réserves.',
            'Prévoir les équipements incendie et leur intégration dans le bâtiment.',
        ],
        'categories' => ['interphonie', 'controle-dacces', 'detection-incendie'],
    ],
];
