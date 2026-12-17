<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
$characters = require __DIR__ . '/data/characters.php';
$cases = require __DIR__ . '/data/cases.php';
init_game($characters, $cases);
$player = $_SESSION['player'];
$selected = $_GET['agent'] ?? 'gibbs';
if (!isset($characters[$selected])) $selected = 'gibbs';
$activeCase = $_SESSION['active_case'];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#090611">
  <title>NCIS: Beyond the Badge</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="ambient ambient-one"></div><div class="ambient ambient-two"></div>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="index.php"><span class="brand-mark">N</span><span>NCIS <small>BEYOND THE BADGE</small></span></a>
    <div class="profile-mini">
      <div class="avatar player-avatar"><?= strtoupper(substr($player['name'],0,1)) ?></div>
      <div><strong><?= e($player['name']) ?></strong><small>Agent spécial · Recrue</small></div>
      <span class="online-dot"></span>
    </div>
    <div class="nav-label">ESPACE DE TRAVAIL</div>
    <button class="nav-item active" data-view="dashboard"><span>◈</span> Tableau de bord</button>
    <button class="nav-item" data-view="messages"><span>✉</span> Conversations <i class="nav-count" id="unread-count">2</i></button>
    <button class="nav-item" data-view="relationships"><span>♡</span> Relations</button>
    <button class="nav-item" data-view="investigations"><span>⌕</span> Enquêtes <i class="nav-count">01</i></button>
    <button class="nav-item" data-view="phone"><span>▣</span> Téléphone</button>
    <div class="sidebar-bottom">
      <div class="secure-card"><span class="secure-icon">◉</span><div><b>CONNEXION SÉCURISÉE</b><small>Réseau NCIS · Washington</small></div><span class="secure-light"></span></div>
      <button class="nav-item" id="profile-button"><span>⚙</span> Mon profil</button>
      <div class="version">BUILD 1.0.0 · FAN PROJECT</div>
    </div>
  </aside>

  <main class="main-content">
    <header class="topbar">
      <div class="breadcrumb"><span>NCIS /</span> <b id="breadcrumb-current">TABLEAU DE BORD</b></div>
      <div class="top-actions"><span class="clock" id="clock">09:41</span><button class="icon-button" title="Notifications">♧<i></i></button><div class="avatar tiny"><?= strtoupper(substr($player['name'],0,1)) ?></div></div>
    </header>

    <section class="view active" id="view-dashboard">
      <div class="welcome-row">
        <div><div class="eyebrow"><span class="pulse"></span> QUARTIER GÉNÉRAL · WASHINGTON D.C.</div>
          <h1>Bienvenue, <em><?= e($player['name']) ?>.</em></h1>
          <p class="muted">L'équipe est déjà au travail. Tu as du pain sur la planche, agent.</p></div>
        <div class="date-chip">DOSSIER PERSONNEL <b>#NC-<?= date('y') ?>-014</b></div>
      </div>
      <div class="hero-card">
        <div class="hero-copy"><span class="tag tag-pink">AFFAIRE EN COURS</span><p class="case-kicker">DOSSIER 001 · PRIORITÉ HAUTE</p>
          <h2>Dernier <em>appel</em></h2>
          <p>Un officier de la Navy est retrouvé mort près du port. Un message crypté a été envoyé depuis son téléphone quelques minutes avant sa mort.</p>
          <button class="primary-button" data-open-case>Reprendre l'enquête <span>↗</span></button>
        </div><div class="hero-art"><div class="radar"><div class="radar-ring"></div><div class="radar-ring"></div><div class="radar-ring"></div><span class="radar-cross">+</span><i class="radar-point"></i></div><span class="art-caption">SIGNAL LOCALISÉ<br><b>38° 54' N · 77° 02' W</b></span></div>
      </div>
      <div class="section-heading"><div><div class="eyebrow">TON ÉQUIPE</div><h2>Accès rapide</h2></div><button class="text-button" data-view="messages">Voir toutes les conversations ↗</button></div>
      <div class="agent-grid">
        <?php foreach (array_slice($characters,0,4,true) as $id=>$agent): ?>
        <button class="agent-card" data-agent="<?= e($id) ?>">
          <div class="agent-avatar <?= e($agent['tone']) ?>"><?= e($agent['initials']) ?><span class="status-dot"></span></div>
          <div class="agent-info"><b><?= e($agent['name']) ?></b><small><?= e($agent['role']) ?></small><span class="agent-status">● Disponible</span></div><span class="card-arrow">↗</span>
        </button>
        <?php endforeach; ?>
      </div>
      <div class="bottom-grid">
        <div class="panel activity-panel"><div class="panel-heading"><div><div class="eyebrow">DERNIÈRES ACTIVITÉS</div><h3>Journal de bord</h3></div><span class="live-label">EN DIRECT</span></div>
          <div class="activity"><span class="activity-icon pink">✉</span><div><b>Nouveau message reçu</b><small>Abby · « Tu dois absolument voir ça ! »</small></div><time>09:32</time></div>
          <div class="activity"><span class="activity-icon purple">⌕</span><div><b>Nouvel indice ajouté</b><small>Dossier 001 · Téléphone de la victime</small></div><time>09:18</time></div>
          <div class="activity"><span class="activity-icon blue">♡</span><div><b>Équipe constituée</b><small>Gibbs t'a ajouté au dossier</small></div><time>Hier</time></div>
        </div>
        <div class="panel progress-panel"><div class="eyebrow">TON ÉVOLUTION</div><h3>Premiers pas au NCIS</h3><div class="progress-number"><strong>01</strong><span>/ 05</span><small>POINTS D'EXPÉRIENCE</small></div><div class="progress-track"><span style="width:20%"></span></div><p class="muted small">Continue les conversations et les enquêtes pour gagner la confiance de l'équipe.</p></div>
      </div>
    </section>

    <section class="view" id="view-messages">
      <div class="page-heading"><div class="eyebrow">MESSAGERIE INTERNE</div><h1>Conversations<span class="pink-dot">.</span></h1><p class="muted">Apprends à connaître l'équipe. Chaque échange compte.</p></div>
      <div class="chat-layout">
        <div class="chat-list panel">
          <div class="chat-list-title">TON ÉQUIPE <span>07 AGENTS</span></div>
          <?php foreach($characters as $id=>$agent): $rel=$_SESSION['relationships'][$id] ?? 0; ?>
          <button class="chat-person <?= $id===$selected?'selected':'' ?>" data-agent="<?= e($id) ?>">
            <div class="agent-avatar small-avatar <?= e($agent['tone']) ?>"><?= e($agent['initials']) ?></div><div class="person-meta"><b><?= e($agent['name']) ?></b><small><?= e($agent['role']) ?></small></div><span class="person-online"></span>
          </button>
          <?php endforeach; ?>
        </div>
        <div class="chat-window panel">
          <div class="chat-header"><div class="agent-avatar small-avatar <?= e($characters[$selected]['tone']) ?>" id="chat-avatar"><?= e($characters[$selected]['initials']) ?></div><div><b id="chat-name"><?= e($characters[$selected]['name']) ?></b><small id="chat-role"><?= e($characters[$selected]['role']) ?> · En ligne</small></div><div class="chat-header-actions"><span class="secure-mini">● CONFIDENTIEL</span><button class="icon-button">•••</button></div></div>
          <div class="chat-context"><span>✦</span> Les conversations peuvent influencer tes relations avec les agents.</div>
          <div class="messages" id="messages">
            <div class="message received"><div class="message-bubble">Alors, nouvelle recrue... Tu t'habitues à l'équipe ?</div><small><?= e($characters[$selected]['name']) ?> · Maintenant</small></div>
          </div>
          <div class="suggestions"><button class="suggestion">Comment s'est passée ta journée ?</button><button class="suggestion">Tu peux me parler de toi ?</button><button class="suggestion">Cette affaire m'intrigue...</button></div>
          <form class="composer" id="chat-form"><input id="chat-input" autocomplete="off" placeholder="Écris ton message..." maxlength="500"><button class="send-button" type="submit">➤</button></form>
          <div class="composer-note">ENTRÉE POUR ENVOYER · TES CHOIX PEUVENT AVOIR DES CONSÉQUENCES</div>
        </div>
      </div>
    </section>

    <section class="view" id="view-relationships">
      <div class="page-heading"><div class="eyebrow">LIENS PERSONNELS</div><h1>Relations<span class="pink-dot">.</span></h1><p class="muted">La confiance ne se gagne pas en un jour. À toi de construire ta place dans l'équipe.</p></div>
      <div class="relationship-grid" id="relationship-grid">
      <?php foreach($characters as $id=>$agent): $rel=$_SESSION['relationships'][$id] ?? 0; ?>
        <div class="relationship-card panel"><div class="relationship-top"><div class="agent-avatar <?= e($agent['tone']) ?>"><?= e($agent['initials']) ?></div><span class="relationship-level"><?= relationship_label($rel) ?></span></div><h3><?= e($agent['name']) ?></h3><p class="muted small"><?= e($agent['role']) ?></p><div class="affinity-line"><span>Affinité</span><b><?= (int)$rel ?>%</b></div><div class="progress-track"><span style="width:<?= (int)$rel ?>%"></span></div><button class="text-button" data-agent="<?= e($id) ?>">Ouvrir la conversation ↗</button></div>
      <?php endforeach; ?>
      </div>
    </section>

    <section class="view" id="view-investigations">
      <div class="page-heading"><div class="eyebrow">UNITÉ D'ENQUÊTE</div><h1>Affaires en cours<span class="pink-dot">.</span></h1><p class="muted">Analyse les indices, confronte les témoignages et découvre la vérité.</p></div>
      <div class="investigation-layout">
        <div class="case-main panel"><div class="case-banner"><span class="tag tag-pink">PRIORITÉ HAUTE</span><span class="case-id">NCIS · CASE 001</span></div><h2>Dernier <em>appel</em></h2><p class="muted">Le quartier général a reçu un appel anonyme concernant la mort suspecte d'un officier de la Navy. Plusieurs éléments ne correspondent pas à la scène de crime.</p><div class="case-stats"><div><small>STATUT</small><b>En investigation</b></div><div><small>INDICES</small><b id="clue-count">0 / 3</b></div><div><small>DIFFICULTÉ</small><b>Intermédiaire</b></div></div><div class="case-divider"></div><h3>Éléments à examiner</h3><div class="clue-list" id="clue-list"><button class="clue-item" data-clue="phone"><span>▣</span><div><b>Téléphone de la victime</b><small>Un dernier message a été envoyé.</small></div><i>＋</i></button><button class="clue-item" data-clue="badge"><span>◇</span><div><b>Badge d'accès</b><small>Une entrée inhabituelle a été enregistrée.</small></div><i>＋</i></button><button class="clue-item" data-clue="witness"><span>◉</span><div><b>Témoignage du gardien</b><small>Il affirme avoir entendu une dispute.</small></div><i>＋</i></button></div><div class="clue-detail" id="clue-detail">Sélectionne un élément pour examiner les informations disponibles.</div></div>
        <div class="panel theory-panel"><div class="eyebrow">ESPACE DE RÉFLEXION</div><h3>Quelle est ta théorie ?</h3><p class="muted small">Choisis l'hypothèse qui te semble la plus probable avec les éléments connus.</p><div class="theory-options"><button data-theory="colleague">Un collègue de la victime</button><button data-theory="intruder">Une intrusion extérieure</button><button data-theory="coverup">Une affaire dissimulée</button></div><div id="theory-feedback" class="theory-feedback">Ton analyse sera enregistrée dans le dossier.</div><button class="primary-button full" id="submit-theory">Soumettre ma théorie <span>↗</span></button></div>
      </div>
    </section>

    <section class="view" id="view-phone">
      <div class="page-heading"><div class="eyebrow">APPAREIL PERSONNEL</div><h1>Téléphone<span class="pink-dot">.</span></h1><p class="muted">Certains agents préfèrent les messages aux discussions de bureau.</p></div>
      <div class="phone-wrap"><div class="phone-frame"><div class="phone-island"></div><div class="phone-status">9:41 <span>●●● ▰</span></div><div class="phone-title">Messages <span>•••</span></div><div class="phone-subtitle">NCIS TEAM</div>
        <?php foreach(array_slice($characters,0,5,true) as $id=>$agent): ?><button class="sms-row" data-agent="<?= e($id) ?>"><div class="agent-avatar small-avatar <?= e($agent['tone']) ?>"><?= e($agent['initials']) ?></div><div><b><?= e($agent['name']) ?></b><small><?= e($agent['phone_preview']) ?></small></div><time>09:32</time></button><?php endforeach; ?>
        <div class="phone-bottom">●　●　●</div></div></div>
    </section>

    <div class="modal-backdrop" id="profile-modal"><div class="modal panel"><button class="modal-close" data-close>×</button><div class="eyebrow">DOSSIER AGENT</div><h2>Ton profil</h2><label for="player-name">Nom affiché</label><input id="player-name" value="<?= e($player['name']) ?>" maxlength="24"><button class="primary-button full" id="save-profile">Enregistrer <span>↗</span></button><p class="muted tiny-note">Les données de cette démo sont conservées dans ta session PHP.</p></div></div>
    <footer>NCIS: BEYOND THE BADGE <span>FAN-MADE PROJECT · NON OFFICIAL</span></footer>
  </main>
</div>
<script>window.NCIS_CONFIG = <?= json_encode(['selected'=>$selected,'relationships'=>$_SESSION['relationships'],'characters'=>array_map(fn($c)=>['name'=>$c['name'],'role'=>$c['role'],'initials'=>$c['initials'],'tone'=>$c['tone']],$characters)], JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;</script>
<script src="assets/js/app.js"></script>
</body></html>