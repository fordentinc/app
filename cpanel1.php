<?php
$currentTime = date('D, d M Y H:i:s T');
$currentUser = 'fordentinc';
$serverHostname = 'server142.cpanel1.net';
$serverIP = '198.51.100.42';
$cpanelVersion = '110.0.1';
$lastLogin = date('d M Y H:i', strtotime('-2 hours')) . ' from 203.0.113.15';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>cPanel1 - Web Hosting Control Panel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy: #1a2332;
    --navy-light: #243447;
    --navy-mid: #1e2d40;
    --orange: #ff6c2f;
    --orange-hover: #e5581f;
    --blue-accent: #2e86de;
    --blue-light: #e8f4fd;
    --green: #27ae60;
    --red: #e74c3c;
    --yellow: #f39c12;
    --text-primary: #1a2332;
    --text-secondary: #5a6a7a;
    --text-muted: #8a9aaa;
    --border: #dde3ea;
    --bg: #f0f3f7;
    --white: #ffffff;
    --card-shadow: 0 2px 8px rgba(26,35,50,0.08);
    --card-shadow-hover: 0 8px 24px rgba(26,35,50,0.16);
    --radius: 8px;
    --transition: all 0.2s ease;
  }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: var(--bg);
    color: var(--text-primary);
    font-size: 13px;
    line-height: 1.5;
  }

  /* ═══════════════════════════════════════════
     HEADER
  ═══════════════════════════════════════════ */
  .header {
    background: linear-gradient(135deg, var(--navy) 0%, var(--navy-mid) 100%);
    padding: 0;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 16px rgba(0,0,0,0.3);
  }

  .header-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    height: 62px;
    border-bottom: 1px solid rgba(255,255,255,0.07);
  }

  .logo-area {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
  }

  .logo-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--orange) 0%, #ff8c5a 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(255,108,47,0.4);
    flex-shrink: 0;
  }

  .logo-text {
    color: #fff;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.5px;
  }

  .logo-text span {
    color: var(--orange);
  }

  .logo-sub {
    color: rgba(255,255,255,0.45);
    font-size: 10px;
    font-weight: 400;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    display: block;
    margin-top: -2px;
  }

  .header-search {
    flex: 1;
    max-width: 420px;
    margin: 0 32px;
    position: relative;
  }

  .header-search input {
    width: 100%;
    padding: 9px 16px 9px 40px;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 24px;
    color: #fff;
    font-size: 13px;
    font-family: inherit;
    outline: none;
    transition: var(--transition);
  }

  .header-search input::placeholder { color: rgba(255,255,255,0.45); }

  .header-search input:focus {
    background: rgba(255,255,255,0.15);
    border-color: var(--orange);
    box-shadow: 0 0 0 3px rgba(255,108,47,0.2);
  }

  .header-search .search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255,255,255,0.45);
    font-size: 13px;
  }

  .header-right {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .hdr-btn {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 8px;
    color: rgba(255,255,255,0.85);
    padding: 7px 14px;
    cursor: pointer;
    font-family: inherit;
    font-size: 12px;
    font-weight: 500;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
  }

  .hdr-btn:hover {
    background: rgba(255,255,255,0.14);
    color: #fff;
  }

  .hdr-btn.notif {
    position: relative;
    padding: 7px 12px;
  }

  .notif-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    background: var(--orange);
    color: #fff;
    border-radius: 50%;
    width: 16px;
    height: 16px;
    font-size: 9px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--navy);
  }

  .logout-btn {
    background: linear-gradient(135deg, var(--orange) 0%, #ff8c5a 100%);
    border: none;
    padding: 7px 16px;
    font-weight: 600;
    color: #fff !important;
  }

  .logout-btn:hover {
    background: linear-gradient(135deg, var(--orange-hover) 0%, var(--orange) 100%);
    opacity: 0.95;
  }

  .header-info-bar {
    display: flex;
    align-items: center;
    gap: 0;
    padding: 0 24px;
    height: 34px;
    background: rgba(0,0,0,0.2);
    font-size: 11px;
    color: rgba(255,255,255,0.5);
    overflow: hidden;
  }

  .header-info-bar .info-item {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 0 16px 0 0;
    margin-right: 16px;
    border-right: 1px solid rgba(255,255,255,0.1);
  }

  .header-info-bar .info-item:last-child {
    border-right: none;
  }

  .header-info-bar i {
    color: rgba(255,255,255,0.35);
    font-size: 10px;
  }

  .header-info-bar strong {
    color: rgba(255,255,255,0.75);
    font-weight: 600;
  }

  /* ═══════════════════════════════════════════
     STATS BAR
  ═══════════════════════════════════════════ */
  .stats-bar {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    padding: 12px 24px;
    display: flex;
    gap: 0;
    overflow-x: auto;
    align-items: stretch;
  }

  .stat-item {
    flex: 1;
    min-width: 110px;
    padding: 0 16px;
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .stat-item:last-child { border-right: none; }
  .stat-item:first-child { padding-left: 0; }

  .stat-label {
    font-size: 10px;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    white-space: nowrap;
  }

  .stat-value {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-primary);
    white-space: nowrap;
  }

  .stat-value .limit {
    font-weight: 400;
    color: var(--text-muted);
    font-size: 11px;
  }

  .stat-bar-wrap {
    height: 4px;
    background: var(--border);
    border-radius: 2px;
    overflow: hidden;
    margin-top: 2px;
  }

  .stat-bar-fill {
    height: 100%;
    border-radius: 2px;
    transition: width 1s ease;
  }

  .fill-blue { background: var(--blue-accent); }
  .fill-orange { background: var(--orange); }
  .fill-green { background: var(--green); }
  .fill-yellow { background: var(--yellow); }

  /* ═══════════════════════════════════════════
     LAYOUT
  ═══════════════════════════════════════════ */
  .main-layout {
    display: flex;
    gap: 0;
    min-height: calc(100vh - 130px);
  }

  .sidebar {
    width: 220px;
    flex-shrink: 0;
    background: var(--white);
    border-right: 1px solid var(--border);
    position: sticky;
    top: 96px;
    height: calc(100vh - 96px);
    overflow-y: auto;
    padding-bottom: 24px;
  }

  .sidebar::-webkit-scrollbar { width: 4px; }
  .sidebar::-webkit-scrollbar-track { background: transparent; }
  .sidebar::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

  .sidebar-nav {
    padding: 12px 0;
  }

  .sidebar-section-label {
    font-size: 9px;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 1.2px;
    padding: 12px 16px 4px;
  }

  .sidebar-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 16px;
    color: var(--text-secondary);
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 500;
    border-left: 3px solid transparent;
    transition: var(--transition);
    cursor: pointer;
  }

  .sidebar-link i {
    width: 16px;
    text-align: center;
    font-size: 12px;
    color: var(--text-muted);
    transition: var(--transition);
  }

  .sidebar-link:hover,
  .sidebar-link.active {
    background: var(--blue-light);
    color: var(--blue-accent);
    border-left-color: var(--blue-accent);
  }

  .sidebar-link:hover i,
  .sidebar-link.active i {
    color: var(--blue-accent);
  }

  .content-area {
    flex: 1;
    padding: 24px;
    overflow: hidden;
  }

  /* ═══════════════════════════════════════════
     SERVER INFO BOX
  ═══════════════════════════════════════════ */
  .server-info-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 14px 16px;
    margin: 12px 12px 0;
  }

  .server-info-title {
    font-size: 10px;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .server-info-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 0;
    border-bottom: 1px solid var(--bg);
    font-size: 11px;
  }

  .server-info-row:last-child { border-bottom: none; }

  .server-info-row .sil {
    color: var(--text-muted);
    font-weight: 500;
  }

  .server-info-row .sir {
    color: var(--text-primary);
    font-weight: 600;
    text-align: right;
  }

  /* ═══════════════════════════════════════════
     SECTION HEADERS
  ═══════════════════════════════════════════ */
  .section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    margin-top: 32px;
  }

  .section-header:first-of-type {
    margin-top: 0;
  }

  .section-header h2 {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
    text-transform: uppercase;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .section-header h2::before {
    content: '';
    display: inline-block;
    width: 4px;
    height: 18px;
    background: linear-gradient(180deg, var(--orange) 0%, #ff8c5a 100%);
    border-radius: 2px;
  }

  .section-header h2 i {
    color: var(--blue-accent);
    font-size: 15px;
  }

  .section-count {
    background: var(--bg);
    color: var(--text-muted);
    border-radius: 20px;
    padding: 2px 10px;
    font-size: 11px;
    font-weight: 600;
  }

  /* ═══════════════════════════════════════════
     CARDS GRID
  ═══════════════════════════════════════════ */
  .cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 10px;
    margin-bottom: 8px;
  }

  .feature-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px 12px 14px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: inherit;
    position: relative;
    overflow: hidden;
  }

  .feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--blue-accent), var(--orange));
    opacity: 0;
    transition: opacity 0.2s ease;
  }

  .feature-card:hover {
    box-shadow: var(--card-shadow-hover);
    transform: translateY(-3px);
    border-color: rgba(46,134,222,0.3);
  }

  .feature-card:hover::before {
    opacity: 1;
  }

  .feature-card:hover .card-icon {
    transform: scale(1.1);
    color: var(--blue-accent);
  }

  .card-icon {
    font-size: 26px;
    color: var(--text-muted);
    transition: var(--transition);
    line-height: 1;
  }

  .card-icon.orange { color: var(--orange); }
  .card-icon.blue   { color: var(--blue-accent); }
  .card-icon.green  { color: var(--green); }
  .card-icon.red    { color: var(--red); }
  .card-icon.yellow { color: var(--yellow); }
  .card-icon.purple { color: #8e44ad; }
  .card-icon.teal   { color: #16a085; }

  .card-label {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--text-primary);
    line-height: 1.3;
  }

  .card-desc {
    font-size: 10px;
    color: var(--text-muted);
    line-height: 1.3;
    margin-top: -2px;
  }

  .card-hidden { display: none !important; }

  /* ═══════════════════════════════════════════
     FAVOURITES
  ═══════════════════════════════════════════ */
  .favourites-section {
    background: linear-gradient(135deg, #1a2332 0%, #243447 100%);
    border-radius: var(--radius);
    padding: 18px 20px;
    margin-bottom: 24px;
  }

  .favourites-title {
    color: rgba(255,255,255,0.6);
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .favourites-title i { color: var(--orange); }

  .favourites-grid {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 8px;
  }

  .fav-card {
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 8px;
    padding: 14px 8px 10px;
    text-align: center;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
  }

  .fav-card:hover {
    background: rgba(255,255,255,0.13);
    border-color: rgba(255,108,47,0.5);
    transform: translateY(-2px);
  }

  .fav-card i {
    font-size: 22px;
    color: rgba(255,255,255,0.75);
    transition: var(--transition);
  }

  .fav-card:hover i { color: var(--orange); }

  .fav-card span {
    font-size: 10px;
    color: rgba(255,255,255,0.55);
    font-weight: 500;
    line-height: 1.3;
  }

  /* ═══════════════════════════════════════════
     BOTTOM PANELS
  ═══════════════════════════════════════════ */
  .bottom-panels {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 16px;
    margin-top: 32px;
  }

  .panel-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--card-shadow);
  }

  .panel-header {
    background: var(--navy);
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .panel-header span {
    color: #fff;
    font-size: 12px;
    font-weight: 600;
  }

  .panel-header i {
    color: var(--orange);
    font-size: 13px;
  }

  .panel-body {
    padding: 12px 16px;
  }

  /* Activity Log */
  .activity-item {
    display: flex;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid var(--bg);
    align-items: flex-start;
  }

  .activity-item:last-child { border-bottom: none; }

  .activity-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-top: 4px;
    flex-shrink: 0;
  }

  .dot-green { background: var(--green); }
  .dot-blue  { background: var(--blue-accent); }
  .dot-orange{ background: var(--orange); }
  .dot-red   { background: var(--red); }

  .activity-text {
    flex: 1;
    font-size: 11.5px;
    color: var(--text-secondary);
    line-height: 1.4;
  }

  .activity-text strong {
    color: var(--text-primary);
    font-weight: 600;
  }

  .activity-time {
    font-size: 10px;
    color: var(--text-muted);
    white-space: nowrap;
    margin-top: 1px;
  }

  /* Quick Links */
  .quick-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid var(--bg);
    color: var(--blue-accent);
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    transition: var(--transition);
    cursor: pointer;
  }

  .quick-link:last-child { border-bottom: none; }

  .quick-link:hover { color: var(--orange); }

  .quick-link i {
    width: 16px;
    text-align: center;
    font-size: 12px;
    color: var(--text-muted);
  }

  .quick-link:hover i { color: var(--orange); }

  /* Service Status */
  .service-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid var(--bg);
    font-size: 12px;
  }

  .service-item:last-child { border-bottom: none; }

  .service-name {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    color: var(--text-primary);
  }

  .service-name i {
    width: 14px;
    text-align: center;
    font-size: 12px;
    color: var(--text-muted);
  }

  .service-status {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
  }

  .status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    animation: pulse 2s infinite;
  }

  .status-running { color: var(--green); }
  .status-running .status-dot { background: var(--green); }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
  }

  /* ═══════════════════════════════════════════
     FOOTER
  ═══════════════════════════════════════════ */
  .footer {
    background: var(--navy);
    color: rgba(255,255,255,0.4);
    text-align: center;
    padding: 16px 24px;
    font-size: 11px;
    margin-top: 32px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .footer a { color: rgba(255,255,255,0.55); text-decoration: none; }
  .footer a:hover { color: var(--orange); }

  /* ═══════════════════════════════════════════
     UTILITY
  ═══════════════════════════════════════════ */
  .search-no-results {
    grid-column: 1 / -1;
    text-align: center;
    padding: 32px;
    color: var(--text-muted);
    font-size: 13px;
    display: none;
  }

  .section-wrapper {
    margin-bottom: 8px;
  }

  .section-hidden {
    display: none;
  }

  /* Tooltip */
  .feature-card[title]:hover::after {
    content: attr(title);
    position: absolute;
    bottom: calc(100% + 6px);
    left: 50%;
    transform: translateX(-50%);
    background: var(--navy);
    color: #fff;
    font-size: 10px;
    padding: 4px 8px;
    border-radius: 4px;
    white-space: nowrap;
    pointer-events: none;
    z-index: 100;
  }

  /* Scrollbar */
  .content-area::-webkit-scrollbar { width: 6px; }
  .content-area::-webkit-scrollbar-track { background: transparent; }
  .content-area::-webkit-scrollbar-thumb { background: var(--border); border-radius: 3px; }

  @media (max-width: 1200px) {
    .favourites-grid { grid-template-columns: repeat(4, 1fr); }
    .bottom-panels { grid-template-columns: 1fr 1fr; }
  }

  @media (max-width: 900px) {
    .sidebar { display: none; }
    .header-info-bar .info-item:nth-child(n+4) { display: none; }
  }

  @media (max-width: 640px) {
    .cards-grid { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); }
    .bottom-panels { grid-template-columns: 1fr; }
    .favourites-grid { grid-template-columns: repeat(4, 1fr); }
  }
</style>
</head>
<body>

<!-- ═══════════ HEADER ═══════════ -->
<header class="header">
  <div class="header-top">
    <a class="logo-area" href="#">
      <div class="logo-icon">c<span style="color:rgba(255,255,255,0.7);font-size:14px;">1</span></div>
      <div>
        <div class="logo-text">cPanel<span>1</span></div>
        <span class="logo-sub">Web Hosting Control Panel</span>
      </div>
    </a>

    <div class="header-search">
      <i class="fas fa-search search-icon"></i>
      <input type="text" id="globalSearch" placeholder="Search features, tools, settings..." autocomplete="off">
    </div>

    <div class="header-right">
      <a class="hdr-btn" href="#">
        <i class="fas fa-user-circle"></i>
        <span><?= htmlspecialchars($currentUser) ?></span>
      </a>
      <a class="hdr-btn notif" href="#" title="Notifications">
        <i class="fas fa-bell"></i>
        <span class="notif-badge">4</span>
      </a>
      <a class="hdr-btn" href="#">
        <i class="fas fa-question-circle"></i>
        <span>Help</span>
      </a>
      <a class="hdr-btn logout-btn" href="#">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </a>
    </div>
  </div>

  <div class="header-info-bar">
    <div class="info-item">
      <i class="fas fa-server"></i>
      <span>Host: <strong><?= htmlspecialchars($serverHostname) ?></strong></span>
    </div>
    <div class="info-item">
      <i class="fas fa-network-wired"></i>
      <span>IP: <strong><?= htmlspecialchars($serverIP) ?></strong></span>
    </div>
    <div class="info-item">
      <i class="fas fa-code-branch"></i>
      <span>cPanel <strong>v<?= htmlspecialchars($cpanelVersion) ?></strong></span>
    </div>
    <div class="info-item">
      <i class="fas fa-clock"></i>
      <span>Last login: <strong><?= htmlspecialchars($lastLogin) ?></strong></span>
    </div>
    <div class="info-item">
      <i class="fas fa-calendar-alt"></i>
      <span><strong><?= $currentTime ?></strong></span>
    </div>
  </div>
</header>

<!-- ═══════════ STATS BAR ═══════════ -->
<div class="stats-bar">
  <div class="stat-item">
    <div class="stat-label">Disk Usage</div>
    <div class="stat-value">4.2 GB <span class="limit">/ 20 GB</span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-blue" style="width:21%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">Bandwidth</div>
    <div class="stat-value">12.4 GB <span class="limit">/ ∞</span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-green" style="width:35%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">Email Accounts</div>
    <div class="stat-value">8 <span class="limit">/ 50</span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-blue" style="width:16%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">FTP Accounts</div>
    <div class="stat-value">3 <span class="limit">/ ∞</span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-green" style="width:20%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">MySQL Databases</div>
    <div class="stat-value">5 <span class="limit">/ ∞</span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-blue" style="width:25%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">Addon Domains</div>
    <div class="stat-value">3 <span class="limit">/ 10</span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-orange" style="width:30%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">Subdomains</div>
    <div class="stat-value">7 <span class="limit">/ ∞</span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-green" style="width:28%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">CPU Usage</div>
    <div class="stat-value">12% <span class="limit"></span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-green" style="width:12%"></div></div>
  </div>
  <div class="stat-item">
    <div class="stat-label">RAM Usage</div>
    <div class="stat-value">38% <span class="limit"></span></div>
    <div class="stat-bar-wrap"><div class="stat-bar-fill fill-yellow" style="width:38%"></div></div>
  </div>
</div>

<!-- ═══════════ MAIN LAYOUT ═══════════ -->
<div class="main-layout">

  <!-- SIDEBAR -->
  <nav class="sidebar">
    <div class="sidebar-nav">

      <div class="server-info-card">
        <div class="server-info-title"><i class="fas fa-server"></i> Server Info</div>
        <div class="server-info-row"><span class="sil">OS</span><span class="sir">CentOS 7.9</span></div>
        <div class="server-info-row"><span class="sil">cPanel</span><span class="sir">110.0.1</span></div>
        <div class="server-info-row"><span class="sil">PHP</span><span class="sir">8.1.12</span></div>
        <div class="server-info-row"><span class="sil">MySQL</span><span class="sir">8.0.30</span></div>
        <div class="server-info-row"><span class="sil">Apache</span><span class="sir">2.4.54</span></div>
        <div class="server-info-row"><span class="sil">Kernel</span><span class="sir">3.10.0</span></div>
      </div>

      <div class="sidebar-section-label">Navigation</div>
      <a class="sidebar-link active" onclick="scrollToSection('favourites')"><i class="fas fa-star"></i> Favourites</a>
      <a class="sidebar-link" onclick="scrollToSection('files')"><i class="fas fa-folder-open"></i> Files</a>
      <a class="sidebar-link" onclick="scrollToSection('databases')"><i class="fas fa-database"></i> Databases</a>
      <a class="sidebar-link" onclick="scrollToSection('email')"><i class="fas fa-envelope"></i> Email</a>
      <a class="sidebar-link" onclick="scrollToSection('domains')"><i class="fas fa-globe"></i> Domains</a>
      <a class="sidebar-link" onclick="scrollToSection('metrics')"><i class="fas fa-chart-bar"></i> Metrics</a>
      <a class="sidebar-link" onclick="scrollToSection('security')"><i class="fas fa-shield-alt"></i> Security</a>
      <a class="sidebar-link" onclick="scrollToSection('software')"><i class="fas fa-puzzle-piece"></i> Software</a>
      <a class="sidebar-link" onclick="scrollToSection('advanced')"><i class="fas fa-cogs"></i> Advanced</a>
      <a class="sidebar-link" onclick="scrollToSection('preferences')"><i class="fas fa-sliders-h"></i> Preferences</a>

      <div class="sidebar-section-label" style="margin-top:8px;">Account</div>
      <a class="sidebar-link" href="#"><i class="fas fa-tachometer-alt"></i> Usage Overview</a>
      <a class="sidebar-link" href="#"><i class="fas fa-file-invoice"></i> Billing</a>
      <a class="sidebar-link" href="#"><i class="fas fa-life-ring"></i> Support</a>
      <a class="sidebar-link" href="#"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </nav>

  <!-- CONTENT -->
  <main class="content-area">

    <!-- FAVOURITES -->
    <div id="favourites" class="favourites-section">
      <div class="favourites-title"><i class="fas fa-star"></i> Favourites &amp; Pinned Items</div>
      <div class="favourites-grid">
        <div class="fav-card">
          <i class="fas fa-folder-open"></i>
          <span>File Manager</span>
        </div>
        <div class="fav-card">
          <i class="fas fa-database"></i>
          <span>phpMyAdmin</span>
        </div>
        <div class="fav-card">
          <i class="fas fa-envelope"></i>
          <span>Email Accounts</span>
        </div>
        <div class="fav-card">
          <i class="fas fa-lock"></i>
          <span>SSL/TLS</span>
        </div>
        <div class="fav-card">
          <i class="fas fa-globe"></i>
          <span>Zone Editor</span>
        </div>
        <div class="fav-card">
          <i class="fas fa-terminal"></i>
          <span>Terminal</span>
        </div>
        <div class="fav-card">
          <i class="fas fa-calendar-check"></i>
          <span>Cron Jobs</span>
        </div>
        <div class="fav-card">
          <i class="fab fa-wordpress"></i>
          <span>WordPress</span>
        </div>
      </div>
    </div>

    <!-- ═══ FILES ═══ -->
    <div id="files" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-folder-open"></i> Files</h2>
        <span class="section-count">9 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-folder-open card-icon orange"></i>
          <div class="card-label">File Manager</div>
          <div class="card-desc">Browse &amp; manage files</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-user-lock card-icon blue"></i>
          <div class="card-label">Directory Privacy</div>
          <div class="card-desc">Password-protect dirs</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-hdd card-icon teal"></i>
          <div class="card-label">Disk Usage</div>
          <div class="card-desc">View storage breakdown</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-sitemap card-icon blue"></i>
          <div class="card-label">FTP Accounts</div>
          <div class="card-desc">Manage FTP users</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-plug card-icon green"></i>
          <div class="card-label">FTP Connections</div>
          <div class="card-desc">View active sessions</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fab fa-git-alt card-icon orange"></i>
          <div class="card-label">Git Version Control</div>
          <div class="card-desc">Manage repositories</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-archive card-icon yellow"></i>
          <div class="card-label">Backup</div>
          <div class="card-desc">Full &amp; partial backups</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-magic card-icon purple"></i>
          <div class="card-label">Backup Wizard</div>
          <div class="card-desc">Step-by-step backup</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-cloud card-icon blue"></i>
          <div class="card-label">Web Disk</div>
          <div class="card-desc">WebDAV file access</div>
        </a>
      </div>
    </div>

    <!-- ═══ DATABASES ═══ -->
    <div id="databases" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-database"></i> Databases</h2>
        <span class="section-count">7 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-database card-icon blue"></i>
          <div class="card-label">MySQL Databases</div>
          <div class="card-desc">Manage MySQL DBs</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-wand-magic-sparkles card-icon orange"></i>
          <div class="card-label">MySQL DB Wizard</div>
          <div class="card-desc">Create DB step-by-step</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-table card-icon teal"></i>
          <div class="card-label">phpMyAdmin</div>
          <div class="card-desc">Web-based DB admin</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-network-wired card-icon yellow"></i>
          <div class="card-label">Remote MySQL</div>
          <div class="card-desc">Allow remote access</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-database card-icon purple"></i>
          <div class="card-label">PostgreSQL DBs</div>
          <div class="card-desc">Manage PostgreSQL DBs</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-wand-magic-sparkles card-icon purple"></i>
          <div class="card-label">PostgreSQL Wizard</div>
          <div class="card-desc">Create PgSQL DB</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-table card-icon green"></i>
          <div class="card-label">phpPgAdmin</div>
          <div class="card-desc">PostgreSQL web admin</div>
        </a>
      </div>
    </div>

    <!-- ═══ EMAIL ═══ -->
    <div id="email" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-envelope"></i> Email</h2>
        <span class="section-count">17 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-at card-icon blue"></i>
          <div class="card-label">Email Accounts</div>
          <div class="card-desc">Create &amp; manage email</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-forward card-icon orange"></i>
          <div class="card-label">Forwarders</div>
          <div class="card-desc">Forward email addresses</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-route card-icon teal"></i>
          <div class="card-label">Email Routing</div>
          <div class="card-desc">Configure MX routing</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-robot card-icon purple"></i>
          <div class="card-label">Autoresponders</div>
          <div class="card-desc">Automatic replies</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-inbox card-icon yellow"></i>
          <div class="card-label">Default Address</div>
          <div class="card-desc">Catch-all address</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-users card-icon green"></i>
          <div class="card-label">Mailing Lists</div>
          <div class="card-desc">Manage list subscriptions</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-shipping-fast card-icon blue"></i>
          <div class="card-label">Track Delivery</div>
          <div class="card-desc">Email delivery status</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-filter card-icon orange"></i>
          <div class="card-label">Global Email Filters</div>
          <div class="card-desc">Server-wide filters</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-filter card-icon teal"></i>
          <div class="card-label">Email Filters</div>
          <div class="card-desc">Per-account filters</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-check-double card-icon green"></i>
          <div class="card-label">Email Deliverability</div>
          <div class="card-desc">SPF, DKIM, DMARC</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-ban card-icon red"></i>
          <div class="card-label">Apache SpamAssassin</div>
          <div class="card-desc">Spam scoring engine</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-shield-virus card-icon red"></i>
          <div class="card-label">Spam Filters</div>
          <div class="card-desc">Block unwanted email</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-key card-icon yellow"></i>
          <div class="card-label">Encryption (GPG)</div>
          <div class="card-desc">Manage GPG keys</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-box card-icon purple"></i>
          <div class="card-label">BoxTrapper</div>
          <div class="card-desc">Challenge-response spam</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-calendar-alt card-icon blue"></i>
          <div class="card-label">Calendar &amp; Contacts</div>
          <div class="card-desc">CalDAV / CardDAV</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-hdd card-icon teal"></i>
          <div class="card-label">Email Disk Usage</div>
          <div class="card-desc">Mailbox storage usage</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-globe card-icon orange"></i>
          <div class="card-label">Webmail</div>
          <div class="card-desc">Access email in browser</div>
        </a>
      </div>
    </div>

    <!-- ═══ DOMAINS ═══ -->
    <div id="domains" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-globe"></i> Domains</h2>
        <span class="section-count">7 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-plus-circle card-icon blue"></i>
          <div class="card-label">Addon Domains</div>
          <div class="card-desc">Host additional domains</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-code-branch card-icon orange"></i>
          <div class="card-label">Subdomains</div>
          <div class="card-desc">Create sub-domains</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-parking card-icon teal"></i>
          <div class="card-label">Aliases</div>
          <div class="card-desc">Parked domain aliases</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-directions card-icon yellow"></i>
          <div class="card-label">Redirects</div>
          <div class="card-desc">URL redirection rules</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-dns card-icon purple"></i>
          <div class="card-label">Zone Editor (DNS)</div>
          <div class="card-desc">Manage DNS records</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-sync-alt card-icon green"></i>
          <div class="card-label">Dynamic DNS</div>
          <div class="card-desc">Auto-update DNS IPs</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-layer-group card-icon blue"></i>
          <div class="card-label">Multisites</div>
          <div class="card-desc">Manage multiple sites</div>
        </a>
      </div>
    </div>

    <!-- ═══ METRICS ═══ -->
    <div id="metrics" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-chart-bar"></i> Metrics &amp; Statistics</h2>
        <span class="section-count">9 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-users card-icon blue"></i>
          <div class="card-label">Visitors (AWStats)</div>
          <div class="card-desc">Web traffic stats</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-exclamation-triangle card-icon red"></i>
          <div class="card-label">Errors</div>
          <div class="card-desc">View error logs</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-tachometer-alt card-icon orange"></i>
          <div class="card-label">Bandwidth</div>
          <div class="card-desc">Bandwidth usage report</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-file-alt card-icon teal"></i>
          <div class="card-label">Raw Access</div>
          <div class="card-desc">Download raw log files</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-chart-line card-icon green"></i>
          <div class="card-label">Webalizer</div>
          <div class="card-desc">Web usage analyzer</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-chart-area card-icon green"></i>
          <div class="card-label">Webalizer FTP</div>
          <div class="card-desc">FTP usage stats</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-microchip card-icon yellow"></i>
          <div class="card-label">CPU &amp; Connections</div>
          <div class="card-desc">Resource usage report</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-signal card-icon purple"></i>
          <div class="card-label">Analog Stats</div>
          <div class="card-desc">Classic log analyzer</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-server card-icon blue"></i>
          <div class="card-label">Resource Usage</div>
          <div class="card-desc">CPU, RAM, I/O usage</div>
        </a>
      </div>
    </div>

    <!-- ═══ SECURITY ═══ -->
    <div id="security" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-shield-alt"></i> Security</h2>
        <span class="section-count">12 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-terminal card-icon blue"></i>
          <div class="card-label">SSH Access</div>
          <div class="card-desc">Manage SSH keys</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-lock card-icon green"></i>
          <div class="card-label">SSL / TLS</div>
          <div class="card-desc">Manage certificates</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-magic card-icon teal"></i>
          <div class="card-label">SSL/TLS Wizard</div>
          <div class="card-desc">Install SSL step-by-step</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-key card-icon yellow"></i>
          <div class="card-label">Manage API Tokens</div>
          <div class="card-desc">Create &amp; revoke tokens</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-ban card-icon red"></i>
          <div class="card-label">IP Blocker</div>
          <div class="card-desc">Block IP addresses</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-link card-icon orange"></i>
          <div class="card-label">Hotlink Protection</div>
          <div class="card-desc">Prevent image leeching</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-user-secret card-icon purple"></i>
          <div class="card-label">Leech Protection</div>
          <div class="card-desc">Detect password sharing</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-shield-virus card-icon red"></i>
          <div class="card-label">ModSecurity</div>
          <div class="card-desc">Web application firewall</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-mobile-alt card-icon blue"></i>
          <div class="card-label">Two-Factor Auth</div>
          <div class="card-desc">Enable 2FA (TOTP)</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-clipboard-check card-icon green"></i>
          <div class="card-label">Security Policy</div>
          <div class="card-desc">Password &amp; session rules</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-virus-slash card-icon red"></i>
          <div class="card-label">Virus Scanner</div>
          <div class="card-desc">Scan for malware</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-certificate card-icon orange"></i>
          <div class="card-label">Let's Encrypt SSL</div>
          <div class="card-desc">Free AutoSSL certs</div>
        </a>
      </div>
    </div>

    <!-- ═══ SOFTWARE ═══ -->
    <div id="software" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-puzzle-piece"></i> Software</h2>
        <span class="section-count">10 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fab fa-php card-icon purple"></i>
          <div class="card-label">MultiPHP Manager</div>
          <div class="card-desc">Set PHP per domain</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-sliders-h card-icon blue"></i>
          <div class="card-label">MultiPHP INI Editor</div>
          <div class="card-desc">Edit php.ini settings</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-box-open card-icon orange"></i>
          <div class="card-label">PHP PEAR Packages</div>
          <div class="card-desc">Manage PEAR modules</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-gem card-icon red"></i>
          <div class="card-label">Perl Modules</div>
          <div class="card-desc">Install Perl modules</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-tachometer-alt card-icon green"></i>
          <div class="card-label">Optimize Website</div>
          <div class="card-desc">Compress content</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fab fa-node-js card-icon green"></i>
          <div class="card-label">Node.js Selector</div>
          <div class="card-desc">Manage Node.js apps</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fab fa-python card-icon blue"></i>
          <div class="card-label">Python Selector</div>
          <div class="card-desc">Manage Python apps</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-gem card-icon red"></i>
          <div class="card-label">Ruby Selector</div>
          <div class="card-desc">Manage Ruby apps</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-rocket card-icon orange"></i>
          <div class="card-label">Softaculous</div>
          <div class="card-desc">1-click app installer</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fab fa-wordpress card-icon blue"></i>
          <div class="card-label">WordPress Manager</div>
          <div class="card-desc">Manage WP installs</div>
        </a>
      </div>
    </div>

    <!-- ═══ ADVANCED ═══ -->
    <div id="advanced" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-cogs"></i> Advanced</h2>
        <span class="section-count">9 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-clock card-icon blue"></i>
          <div class="card-label">Cron Jobs</div>
          <div class="card-desc">Schedule automated tasks</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-search-location card-icon teal"></i>
          <div class="card-label">Track DNS</div>
          <div class="card-desc">DNS propagation check</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-list-ol card-icon orange"></i>
          <div class="card-label">Index Manager</div>
          <div class="card-desc">Directory listing settings</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-exclamation-circle card-icon red"></i>
          <div class="card-label">Error Pages</div>
          <div class="card-desc">Custom 404/500 pages</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-file-code card-icon purple"></i>
          <div class="card-label">Apache Handlers</div>
          <div class="card-desc">File type handlers</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-file-alt card-icon yellow"></i>
          <div class="card-label">MIME Types</div>
          <div class="card-desc">Configure MIME types</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-virus-slash card-icon red"></i>
          <div class="card-label">Virus Scanner</div>
          <div class="card-desc">Scan files for threats</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-terminal card-icon green"></i>
          <div class="card-label">Terminal</div>
          <div class="card-desc">Web-based SSH terminal</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-bolt card-icon orange"></i>
          <div class="card-label">PageSpeed</div>
          <div class="card-desc">Optimize page load speed</div>
        </a>
      </div>
    </div>

    <!-- ═══ PREFERENCES ═══ -->
    <div id="preferences" class="section-wrapper">
      <div class="section-header">
        <h2><i class="fas fa-sliders-h"></i> Preferences</h2>
        <span class="section-count">7 tools</span>
      </div>
      <div class="cards-grid">
        <a class="feature-card" href="#">
          <i class="fas fa-key card-icon blue"></i>
          <div class="card-label">Password &amp; Security</div>
          <div class="card-desc">Change your password</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-language card-icon teal"></i>
          <div class="card-label">Change Language</div>
          <div class="card-desc">Select interface language</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-paint-brush card-icon purple"></i>
          <div class="card-label">Change Style</div>
          <div class="card-desc">Choose UI theme</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-address-card card-icon orange"></i>
          <div class="card-label">Contact Information</div>
          <div class="card-desc">Update contact details</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-users-cog card-icon green"></i>
          <div class="card-label">User Manager</div>
          <div class="card-desc">Manage sub-accounts</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-toggle-on card-icon yellow"></i>
          <div class="card-label">Feature Manager</div>
          <div class="card-desc">Enable/disable features</div>
        </a>
        <a class="feature-card" href="#">
          <i class="fas fa-bell card-icon blue"></i>
          <div class="card-label">Notifications</div>
          <div class="card-desc">Manage alert settings</div>
        </a>
      </div>
    </div>

    <!-- No results message -->
    <div id="noResults" style="display:none; text-align:center; padding:48px; color:var(--text-muted);">
      <i class="fas fa-search" style="font-size:40px; margin-bottom:16px; display:block; opacity:0.3;"></i>
      <div style="font-size:16px; font-weight:600; margin-bottom:8px;">No features found</div>
      <div style="font-size:13px;">Try a different search term</div>
    </div>

    <!-- ═══ BOTTOM PANELS ═══ -->
    <div class="bottom-panels">

      <!-- Recent Activity -->
      <div class="panel-card">
        <div class="panel-header">
          <i class="fas fa-history"></i>
          <span>Recent Activity</span>
        </div>
        <div class="panel-body">
          <div class="activity-item">
            <div class="activity-dot dot-green"></div>
            <div class="activity-text"><strong>SSL Certificate</strong> installed on fordentinc.com</div>
            <div class="activity-time"><?= date('H:i', strtotime('-8 minutes')) ?></div>
          </div>
          <div class="activity-item">
            <div class="activity-dot dot-blue"></div>
            <div class="activity-text"><strong>Email account</strong> info@fordentinc.com created</div>
            <div class="activity-time"><?= date('H:i', strtotime('-42 minutes')) ?></div>
          </div>
          <div class="activity-item">
            <div class="activity-dot dot-orange"></div>
            <div class="activity-text"><strong>Subdomain</strong> shop.fordentinc.com added</div>
            <div class="activity-time"><?= date('H:i', strtotime('-1 hour')) ?></div>
          </div>
          <div class="activity-item">
            <div class="activity-dot dot-green"></div>
            <div class="activity-text"><strong>MySQL DB</strong> fordentinc_wp2 created</div>
            <div class="activity-time"><?= date('H:i', strtotime('-3 hours')) ?></div>
          </div>
          <div class="activity-item">
            <div class="activity-dot dot-blue"></div>
            <div class="activity-text"><strong>WordPress</strong> 6.4.1 installed via Softaculous</div>
            <div class="activity-time"><?= date('H:i', strtotime('-5 hours')) ?></div>
          </div>
          <div class="activity-item">
            <div class="activity-dot dot-orange"></div>
            <div class="activity-text"><strong>Cron job</strong> modified (daily backup)</div>
            <div class="activity-time"><?= date('d M', strtotime('-1 day')) ?></div>
          </div>
          <div class="activity-item">
            <div class="activity-dot dot-green"></div>
            <div class="activity-text"><strong>FTP account</strong> ftpuser@fordentinc.com created</div>
            <div class="activity-time"><?= date('d M', strtotime('-2 days')) ?></div>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="panel-card">
        <div class="panel-header">
          <i class="fas fa-bolt"></i>
          <span>Quick Links</span>
        </div>
        <div class="panel-body">
          <a class="quick-link" href="#"><i class="fas fa-globe"></i> Visit fordentinc.com</a>
          <a class="quick-link" href="#"><i class="fas fa-envelope"></i> Open Webmail</a>
          <a class="quick-link" href="#"><i class="fas fa-table"></i> Open phpMyAdmin</a>
          <a class="quick-link" href="#"><i class="fas fa-folder-open"></i> File Manager (public_html)</a>
          <a class="quick-link" href="#"><i class="fas fa-terminal"></i> Open Terminal</a>
          <a class="quick-link" href="#"><i class="fab fa-wordpress"></i> WordPress Admin</a>
          <a class="quick-link" href="#"><i class="fas fa-archive"></i> Create Backup</a>
          <a class="quick-link" href="#"><i class="fas fa-chart-bar"></i> View AWStats</a>
          <a class="quick-link" href="#"><i class="fas fa-lock"></i> Renew SSL Certificate</a>
          <a class="quick-link" href="#"><i class="fas fa-life-ring"></i> Submit Support Ticket</a>
        </div>
      </div>

      <!-- Service Status -->
      <div class="panel-card">
        <div class="panel-header">
          <i class="fas fa-heartbeat"></i>
          <span>Service Status</span>
        </div>
        <div class="panel-body">
          <div class="service-item">
            <div class="service-name"><i class="fas fa-server"></i> Apache HTTP</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div class="service-item">
            <div class="service-name"><i class="fas fa-database"></i> MySQL Server</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div class="service-item">
            <div class="service-name"><i class="fas fa-sitemap"></i> FTP Server</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div class="service-item">
            <div class="service-name"><i class="fas fa-project-diagram"></i> DNS (BIND)</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div class="service-item">
            <div class="service-name"><i class="fas fa-envelope"></i> Mail (Exim)</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div class="service-item">
            <div class="service-name"><i class="fas fa-inbox"></i> IMAP (Dovecot)</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div class="service-item">
            <div class="service-name"><i class="fas fa-cog"></i> cPanel Service</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div class="service-item">
            <div class="service-name"><i class="fas fa-shield-alt"></i> CSF Firewall</div>
            <div class="service-status status-running"><div class="status-dot"></div> Running</div>
          </div>
          <div style="margin-top:12px; padding:8px; background:var(--bg); border-radius:6px; text-align:center;">
            <div style="font-size:10px; color:var(--text-muted); margin-bottom:4px;">Last checked</div>
            <div style="font-size:12px; font-weight:600; color:var(--green);"><?= date('H:i:s') ?> &mdash; All systems operational</div>
          </div>
        </div>
      </div>

    </div>
    <!-- end bottom panels -->

  </main>
</div>

<!-- ═══════════ FOOTER ═══════════ -->
<footer class="footer">
  <div>
    &copy; <?= date('Y') ?> <strong style="color:rgba(255,255,255,0.65);">cPanel1, LLC</strong> &mdash; All rights reserved.
    &nbsp;|&nbsp; <a href="#">Privacy Policy</a> &nbsp;|&nbsp; <a href="#">Terms of Service</a>
  </div>
  <div>
    cPanel Version <strong style="color:rgba(255,255,255,0.6);"><?= htmlspecialchars($cpanelVersion) ?></strong>
    &nbsp;&bull;&nbsp; PHP <strong style="color:rgba(255,255,255,0.6);"><?= phpversion() ?></strong>
    &nbsp;&bull;&nbsp; Server Time: <strong style="color:rgba(255,255,255,0.6);" id="footerClock"><?= date('H:i:s') ?></strong>
  </div>
</footer>

<script>
// ─── Search Functionality ───────────────────────────────────────────
(function() {
  const searchInput = document.getElementById('globalSearch');
  const allCards    = document.querySelectorAll('.feature-card');
  const sections    = document.querySelectorAll('.section-wrapper');
  const noResults   = document.getElementById('noResults');

  searchInput.addEventListener('input', function() {
    const q = this.value.trim().toLowerCase();

    if (!q) {
      allCards.forEach(c => c.classList.remove('card-hidden'));
      sections.forEach(s => s.classList.remove('section-hidden'));
      noResults.style.display = 'none';
      return;
    }

    let anyVisible = false;

    sections.forEach(function(section) {
      const cards = section.querySelectorAll('.feature-card');
      let sectionHasMatch = false;

      cards.forEach(function(card) {
        const label = (card.querySelector('.card-label')  || {}).textContent || '';
        const desc  = (card.querySelector('.card-desc')   || {}).textContent || '';
        const text  = (label + ' ' + desc).toLowerCase();

        if (text.includes(q)) {
          card.classList.remove('card-hidden');
          sectionHasMatch = true;
          anyVisible = true;
        } else {
          card.classList.add('card-hidden');
        }
      });

      if (sectionHasMatch) {
        section.classList.remove('section-hidden');
      } else {
        section.classList.add('section-hidden');
      }
    });

    noResults.style.display = anyVisible ? 'none' : 'block';
  });
})();

// ─── Sidebar active link ────────────────────────────────────────────
function scrollToSection(id) {
  const el = document.getElementById(id);
  if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
  document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
  event.currentTarget.classList.add('active');
}

// ─── Live clock ────────────────────────────────────────────────────
(function() {
  const clock = document.getElementById('footerClock');
  if (!clock) return;
  setInterval(function() {
    const now  = new Date();
    const h    = String(now.getHours()).padStart(2, '0');
    const m    = String(now.getMinutes()).padStart(2, '0');
    const s    = String(now.getSeconds()).padStart(2, '0');
    clock.textContent = h + ':' + m + ':' + s;
  }, 1000);
})();

// ─── Notification bell ─────────────────────────────────────────────
(function() {
  const bell = document.querySelector('.hdr-btn.notif');
  if (!bell) return;
  bell.addEventListener('click', function(e) {
    e.preventDefault();
    this.style.animation = 'none';
    const badge = this.querySelector('.notif-badge');
    if (badge) {
      badge.style.background = '#888';
      badge.textContent = '0';
    }
  });
})();
</script>

</body>
</html>
