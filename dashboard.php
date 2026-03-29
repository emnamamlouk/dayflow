<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$userName = $_SESSION['user_name'];
$initials = strtoupper(substr($userName, 0, 2));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Planner</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --coral:#d9614c;--coral-dk:#b84c39;--coral-lt:#f2917e;
  --peach:#f7ddd4;--peach-lt:#fdf0eb;--peach-mid:#fde8d8;
  --bg:#fdf6f0;--card:#fff;--text:#2d1a14;--muted:#a87060;--border:#edd9d0;
  --sw:220px;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--text);display:flex;min-height:100vh;}

/* SIDEBAR */
.sb{width:var(--sw);background:var(--card);border-right:1px solid var(--border);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;z-index:100;transition:transform .3s;}
.sb-logo{padding:24px 20px 18px;border-bottom:1px solid var(--border);}
.sb-logo h1{font-family:'DM Serif Display',serif;font-size:20px;color:var(--coral-dk);}
.sb-logo span{font-size:11px;color:var(--muted);}
.sb-nav{flex:1;padding:14px 10px;overflow-y:auto;}
.nav-sec{font-size:10px;font-weight:700;color:var(--muted);letter-spacing:.1em;padding:0 10px;margin:14px 0 5px;text-transform:uppercase;}
.ni{display:flex;align-items:center;gap:9px;padding:9px 12px;border-radius:10px;cursor:pointer;font-size:13px;font-weight:500;color:var(--muted);margin-bottom:2px;transition:all .15s;}
.ni:hover{background:var(--peach-mid);color:var(--coral-dk);}
.ni.active{background:var(--peach-mid);color:var(--coral-dk);font-weight:600;}
.ni-icon{font-size:16px;width:20px;text-align:center;}
.sb-foot{padding:14px;border-top:1px solid var(--border);}
.lang-toggle{display:flex;gap:4px;margin-bottom:10px;}
.lang-btn{flex:1;padding:5px;border:1px solid var(--border);border-radius:7px;background:none;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:600;color:var(--muted);cursor:pointer;transition:all .2s;}
.lang-btn.active{background:var(--coral);color:#fff;border-color:var(--coral);}
.user-chip{display:flex;align-items:center;gap:10px;margin-bottom:10px;cursor:pointer;}
.user-chip:hover .av{background:var(--coral-lt);}
.av{width:36px;height:36px;border-radius:50%;background:var(--peach);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:var(--coral-dk);flex-shrink:0;transition:background .2s;}
.ui p{font-size:13px;font-weight:600;color:var(--text);}
.ui span{font-size:11px;color:var(--muted);}
.logout-btn{width:100%;background:none;border:1px solid var(--border);border-radius:8px;padding:7px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;color:var(--muted);transition:all .2s;}
.logout-btn:hover{background:var(--peach-mid);color:var(--coral-dk);}

/* MAIN */
.main{margin-left:var(--sw);flex:1;display:flex;flex-direction:column;}
.topbar{background:var(--card);border-bottom:1px solid var(--border);padding:14px 26px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.tb-left h2{font-size:17px;font-weight:700;color:var(--coral-dk);}
.tb-left span{font-size:11px;color:var(--muted);}
.wk-nav{display:flex;align-items:center;gap:8px;}
.wk-nav button{background:var(--peach-mid);border:none;border-radius:8px;padding:6px 13px;cursor:pointer;font-size:14px;color:var(--coral-dk);font-weight:700;}
.wk-nav button:hover{background:var(--peach);}
.wk-label{font-size:13px;font-weight:600;color:var(--coral-dk);min-width:130px;text-align:center;}
.hamburger{display:none;background:none;border:none;cursor:pointer;font-size:22px;color:var(--coral-dk);padding:4px;}
.sb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.3);z-index:99;}

.content{padding:22px 26px;flex:1;}
.page{display:none;}
.page.active{display:block;}

/* QUOTE */
.quote-bar{background:var(--coral-dk);border-radius:14px;padding:14px 18px;margin-bottom:18px;display:flex;align-items:center;gap:12px;}
.quote-bar p{font-size:13px;color:#fff;font-style:italic;flex:1;line-height:1.5;}
.quote-bar button{background:rgba(255,255,255,.18);border:none;border-radius:8px;color:#fff;padding:6px 12px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;white-space:nowrap;}



/* CHART */
.chart-card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:16px 18px;margin-bottom:18px;}
.chart-card h3{font-size:11px;font-weight:700;color:var(--coral-dk);letter-spacing:.05em;margin-bottom:12px;text-transform:uppercase;}
.bar-chart{display:flex;align-items:flex-end;gap:8px;height:90px;}
.bc{display:flex;flex-direction:column;align-items:center;gap:4px;flex:1;}
.bbar{width:100%;border-radius:5px 5px 0 0;background:var(--coral-lt);min-height:3px;transition:height .5s;}
.bbar.tb{background:var(--coral-dk);}
.bpct{font-size:10px;font-weight:600;color:var(--coral);}
.bday{font-size:10px;color:var(--muted);font-weight:500;}

/* DAY CARDS */
.dg1{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:10px;}
.dg2{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;}
.dc{background:var(--card);border:1px solid var(--border);border-radius:14px;overflow:hidden;transition:box-shadow .2s;}
.dc:hover{box-shadow:0 4px 16px rgba(192,80,50,.10);}
.dc.today{border:2px solid var(--coral-dk);}
.dh{padding:9px 12px 7px;background:var(--coral-lt);}
.dh.th{background:var(--coral-dk);}
.dh-name{font-size:12px;font-weight:700;color:#fff;}
.dh-date{font-size:10px;color:rgba(255,255,255,.8);}
.db{padding:9px 11px;}
.tlbl{font-size:10px;font-weight:700;color:var(--coral);letter-spacing:.05em;margin-bottom:6px;text-transform:uppercase;}
.trow{display:flex;align-items:flex-start;gap:6px;margin-bottom:5px;}
.trow input[type=checkbox]{accent-color:var(--coral);width:13px;height:13px;cursor:pointer;flex-shrink:0;margin-top:2px;}
.trow label{font-size:11px;color:var(--text);cursor:pointer;line-height:1.4;flex:1;}
.trow.done label{text-decoration:line-through;color:var(--muted);}
.ch-actions{display:flex;gap:2px;flex-shrink:0;}
.ch-btn{font-size:10px;color:var(--muted);cursor:pointer;padding:1px 3px;border-radius:4px;border:none;background:none;line-height:1;}
.ch-btn:hover{color:var(--coral-dk);background:var(--peach-mid);}
.add-row{display:flex;align-items:center;gap:5px;margin-top:6px;}
.add-row input{font-size:11px;border:1px solid var(--border);border-radius:7px;padding:4px 8px;width:100%;background:var(--peach-lt);color:var(--text);outline:none;font-family:'DM Sans',sans-serif;}
.add-row input:focus{border-color:var(--coral-lt);}
.add-row button{background:var(--coral-lt);color:#fff;border:none;border-radius:7px;width:22px;height:22px;cursor:pointer;font-size:16px;font-weight:700;flex-shrink:0;display:flex;align-items:center;justify-content:center;}
.add-row button:hover{background:var(--coral);}
.ring-sec{display:flex;flex-direction:column;align-items:center;padding:7px 0 9px;gap:3px;border-top:1px solid var(--peach-mid);margin-top:7px;}
.rl{font-size:10px;color:var(--coral);font-weight:600;}
.rp{font-size:13px;font-weight:700;color:var(--coral-dk);}
.rs{font-size:10px;color:var(--muted);}
svg.pr{transform:rotate(-90deg);}
.prt{fill:none;stroke:var(--peach-mid);stroke-width:7;}
.prf{fill:none;stroke:var(--coral-lt);stroke-width:7;stroke-linecap:round;transition:stroke-dashoffset .6s ease;}
.prf.tr{stroke:var(--coral-dk);}

/* GOALS */
.pg-title{font-family:'DM Serif Display',serif;font-size:22px;color:var(--coral-dk);margin-bottom:18px;}
.add-goal-form{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:24px;margin-bottom:22px;}
.add-goal-form h3{font-size:14px;font-weight:700;color:var(--coral-dk);margin-bottom:18px;display:flex;align-items:center;gap:7px;}
.goal-form-row{display:flex;flex-direction:column;gap:12px;margin-bottom:16px;}
.goal-form-field{display:flex;flex-direction:column;gap:5px;}
.goal-form-field label{font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;}
.goal-form-field input{font-family:'DM Sans',sans-serif;font-size:13px;border:1.5px solid var(--border);border-radius:10px;padding:10px 14px;background:var(--peach-lt);color:var(--text);outline:none;width:100%;transition:border-color .2s,box-shadow .2s;}
.goal-form-field input:focus{border-color:var(--coral-lt);box-shadow:0 0 0 3px rgba(217,97,76,.08);}
.goal-form-inline{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.color-row{display:flex;align-items:center;gap:10px;margin-bottom:16px;}
.color-row label{font-size:11px;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em;}
.color-dot{width:26px;height:26px;border-radius:50%;cursor:pointer;border:3px solid transparent;transition:border-color .2s,transform .15s;}
.color-dot:hover{transform:scale(1.1);}
.color-dot.selected{border-color:var(--text);}
.add-goal-btn{background:var(--coral-dk);color:#fff;border:none;border-radius:10px;padding:11px 24px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:600;font-size:13px;transition:background .2s;}
.add-goal-btn:hover{background:var(--coral);}
.goals-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
.goal-card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:18px;position:relative;}
.goal-card-bar{height:5px;border-radius:16px 16px 0 0;position:absolute;top:0;left:0;right:0;}
.goal-pct{font-size:24px;font-weight:700;margin:8px 0 2px;}
.goal-card h4{font-size:14px;font-weight:700;color:var(--text);margin-bottom:6px;}
.goal-deadline{font-size:11px;color:var(--muted);margin-bottom:10px;}
.progress-bar-wrap{background:var(--peach-mid);border-radius:20px;height:10px;overflow:hidden;margin-bottom:8px;}
.progress-bar-fill{height:100%;border-radius:20px;transition:width .5s;}
.goal-meta{display:flex;justify-content:space-between;font-size:11px;color:var(--muted);margin-bottom:8px;}
.goal-input-row{display:flex;align-items:center;gap:8px;}
.goal-input-row input[type=range]{flex:1;}
.goal-input-row span{font-size:12px;font-weight:600;min-width:35px;}
.goal-del{font-size:11px;color:var(--muted);cursor:pointer;margin-top:8px;display:inline-block;}
.goal-del:hover{color:#c0392b;}

/* NOTES */
.notes-today{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:18px;}
.notes-today h3{font-size:15px;font-weight:700;color:var(--coral-dk);margin-bottom:12px;}
.notes-today textarea{width:100%;border:1px solid var(--border);border-radius:10px;padding:12px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);background:var(--peach-lt);resize:none;outline:none;height:140px;transition:border-color .2s;}
.notes-today textarea:focus{border-color:var(--coral-lt);}
.save-note-btn{margin-top:10px;background:var(--coral-dk);border:none;border-radius:9px;padding:8px 20px;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;color:#fff;cursor:pointer;}
.save-note-btn:hover{background:var(--coral);}
.notes-history-toggle{display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;font-weight:600;color:var(--coral-dk);margin-bottom:12px;user-select:none;}
.notes-history{display:none;}
.notes-history.open{display:block;}
.note-hist-card{background:var(--card);border:1px solid var(--border);border-radius:12px;padding:14px;margin-bottom:10px;}
.note-hist-card h4{font-size:12px;font-weight:700;color:var(--coral-dk);margin-bottom:6px;}
.note-hist-card p{font-size:12px;color:var(--text);line-height:1.6;white-space:pre-wrap;}

/* STATS */
.big-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;margin-bottom:18px;}
.big-stat{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:20px;}
.big-stat h4{font-size:11px;font-weight:700;color:var(--muted);letter-spacing:.05em;margin-bottom:10px;text-transform:uppercase;}
.big-num{font-size:40px;font-weight:700;color:var(--coral-dk);line-height:1;}
.big-sub{font-size:12px;color:var(--muted);margin-top:4px;}
/* Line chart */
.line-chart-card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px 20px;margin-bottom:18px;}
.line-chart-card h3{font-size:11px;font-weight:700;color:var(--coral-dk);letter-spacing:.05em;margin-bottom:4px;text-transform:uppercase;}
.line-chart-sub{font-size:11px;color:var(--muted);margin-bottom:14px;}
.line-chart-svg{width:100%;overflow:visible;}
.lc-point{fill:var(--coral-dk);transition:r .2s;}
.lc-point:hover{r:6;}

/* PROFILE */
.profile-header{background:var(--coral-dk);border-radius:16px;padding:24px 28px;margin-bottom:20px;display:flex;align-items:center;gap:20px;}
.profile-av-wrap{position:relative;flex-shrink:0;}
.profile-av{width:76px;height:76px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:700;color:#fff;flex-shrink:0;overflow:hidden;object-fit:cover;}
.profile-av img{width:100%;height:100%;object-fit:cover;border-radius:50%;}
.av-edit-btn{position:absolute;bottom:0;right:0;width:24px;height:24px;background:#fff;border-radius:50%;border:none;cursor:pointer;font-size:12px;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 4px rgba(0,0,0,.2);transition:background .2s;}
.av-edit-btn:hover{background:var(--peach);}
.av-del-btn{position:absolute;top:0;right:0;width:20px;height:20px;background:#e74c3c;border-radius:50%;border:none;cursor:pointer;font-size:10px;color:#fff;display:none;align-items:center;justify-content:center;box-shadow:0 1px 4px rgba(0,0,0,.2);}
.av-del-btn.visible{display:flex;}
.profile-info{flex:1;display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;}
.profile-info-left h2{font-size:20px;font-weight:700;color:#fff;margin-bottom:4px;}
.profile-info-left p{font-size:13px;color:rgba(255,255,255,.75);}
.profile-header-actions{display:flex;flex-direction:column;gap:7px;flex-shrink:0;}
.ph-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:10px;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:all .2s;}
.ph-btn-edit{background:rgba(255,255,255,.18);color:#fff;}
.ph-btn-edit:hover{background:rgba(255,255,255,.3);}
.ph-btn-delete{background:rgba(231,76,60,.25);color:#ffcccc;border:1px solid rgba(231,76,60,.4);}
.ph-btn-delete:hover{background:rgba(231,76,60,.4);}
/* Goals card in profile */
.profile-goals-card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px 20px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;}
.pgc-left{display:flex;align-items:center;gap:12px;}
.pgc-num{font-size:36px;font-weight:700;color:var(--coral-dk);line-height:1;}
.pgc-info p{font-size:13px;font-weight:700;color:var(--text);}
.pgc-info span{font-size:11px;color:var(--muted);}
.pgc-btn{background:var(--peach-mid);color:var(--coral-dk);border:none;border-radius:10px;padding:9px 18px;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:background .2s;}
.pgc-btn:hover{background:var(--peach);}
.profile-section{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:20px;margin-bottom:16px;}
.profile-section h3{font-size:14px;font-weight:700;color:var(--coral-dk);margin-bottom:16px;}
/* MISSING CHALLENGES PAGE */
.mc-header{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px 20px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
.mc-header-left h3{font-size:16px;font-weight:700;color:#e74c3c;margin-bottom:3px;}
.mc-header-left p{font-size:12px;color:var(--muted);}
.mc-count{font-size:36px;font-weight:700;color:#e74c3c;}
.mc-empty{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:40px;text-align:center;}
.mc-empty-icon{font-size:40px;margin-bottom:12px;}
.mc-empty p{font-size:14px;font-weight:600;color:var(--coral-dk);margin-bottom:4px;}
.mc-empty span{font-size:12px;color:var(--muted);}
.mc-group{margin-bottom:18px;}
.mc-group-date{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px;display:flex;align-items:center;gap:7px;}
.mc-group-date::after{content:'';flex:1;height:1px;background:var(--border);}
.mc-item{background:var(--card);border:1px solid var(--border);border-radius:11px;padding:13px 16px;margin-bottom:6px;display:flex;align-items:center;justify-content:space-between;gap:10px;transition:box-shadow .15s;}
.mc-item:hover{box-shadow:0 2px 10px rgba(192,80,50,.1);}
.mc-item-title{font-size:13px;font-weight:500;color:var(--text);flex:1;}
.mc-item-date{font-size:11px;color:#e74c3c;font-weight:600;background:#fdf0ee;padding:3px 9px;border-radius:20px;}
.mc-done-btn{background:var(--peach-mid);color:var(--coral-dk);border:none;border-radius:8px;padding:6px 12px;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:600;cursor:pointer;transition:background .2s;}
.mc-done-btn:hover{background:#d4f4e7;color:#2e7d5e;}
.pf-field{margin-bottom:12px;}
.pf-field label{display:block;font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:5px;}
.pf-field input{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);background:var(--peach-lt);outline:none;}
.pf-field input:focus{border-color:var(--coral-lt);}
.pf-actions{display:flex;gap:10px;margin-top:6px;flex-wrap:wrap;}
.btn-save{background:var(--coral-dk);color:#fff;border:none;border-radius:10px;padding:10px 22px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:600;font-size:13px;}
.btn-save:hover{background:var(--coral);}
.btn-danger{background:#fdf0ee;color:#c0392b;border:1px solid #f5c6c0;border-radius:10px;padding:10px 22px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:600;font-size:13px;}
.btn-danger:hover{background:#f5c6c0;}
.pf-msg{font-size:12px;margin-top:8px;padding:7px 12px;border-radius:8px;display:none;}
.pf-msg.ok{background:#edf8f2;color:#2e7d5e;display:block;}
.pf-msg.err{background:#fdf0ee;color:#c0392b;display:block;}

/* STAT DETAIL PAGE */
.page-stat-detail{display:none;}
.page-stat-detail.active{display:block;}
.stat-detail-back{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:var(--coral-dk);cursor:pointer;margin-bottom:24px;padding:8px 16px;border-radius:10px;background:var(--peach-mid);border:none;font-family:'DM Sans',sans-serif;transition:background .2s;}
.stat-detail-back:hover{background:var(--peach);}
/* big number hero */
.sdd-hero{display:flex;align-items:center;gap:24px;background:var(--coral-dk);border-radius:20px;padding:28px 32px;margin-bottom:24px;}
.sdd-hero-num{font-family:'DM Serif Display',serif;font-size:64px;color:#fff;line-height:1;}
.sdd-hero-info h2{font-size:18px;font-weight:700;color:#fff;margin-bottom:6px;}
.sdd-hero-info p{font-size:13px;color:rgba(255,255,255,.75);line-height:1.5;}
/* simple 3-box row */
.sdd-boxes{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;}
.sdd-box{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:20px 18px;text-align:center;}
.sdd-box-num{font-size:32px;font-weight:700;color:var(--coral-dk);margin-bottom:4px;}
.sdd-box-lbl{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;}
/* progress visual */
.sdd-progress-wrap{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:22px 24px;margin-bottom:24px;}
.sdd-progress-wrap h3{font-size:13px;font-weight:700;color:var(--coral-dk);margin-bottom:16px;}
.sdd-bar-row{display:flex;align-items:center;gap:14px;margin-bottom:12px;}
.sdd-bar-lbl{font-size:12px;font-weight:600;color:var(--text);width:80px;flex-shrink:0;}
.sdd-bar-track{flex:1;background:var(--peach-mid);border-radius:20px;height:12px;overflow:hidden;}
.sdd-bar-fill{height:100%;border-radius:20px;transition:width .6s ease;}
.sdd-bar-pct{font-size:12px;font-weight:700;width:36px;text-align:right;flex-shrink:0;}
/* tip card */
.sdd-tip{background:var(--peach-lt);border:1px solid var(--border);border-radius:14px;padding:16px 20px;margin-bottom:24px;font-size:13px;color:var(--text);line-height:1.6;}
.sdd-tip strong{color:var(--coral-dk);}
/* nav row */
.sdd-nav{display:flex;gap:10px;flex-wrap:wrap;}
.sdd-nav-btn{display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:11px;background:var(--card);border:1px solid var(--border);font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;color:var(--text);cursor:pointer;transition:all .2s;}
.sdd-nav-btn:hover{background:var(--peach-mid);border-color:var(--coral-lt);color:var(--coral-dk);}
.sdd-nav-btn.primary{background:var(--coral-dk);border-color:var(--coral-dk);color:#fff;}
.sdd-nav-btn.primary:hover{background:var(--coral);}
.sd-link-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:9px;background:var(--peach-mid);border:none;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;color:var(--coral-dk);cursor:pointer;transition:background .2s;}
.sd-link-btn:hover{background:var(--peach);}

/* TRACKER ENHANCEMENTS */
.tracker-duration-bar{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:14px 18px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
.td-info{display:flex;align-items:center;gap:16px;}
.td-pill{display:flex;align-items:center;gap:6px;background:var(--peach-mid);border-radius:20px;padding:5px 12px;}
.td-pill span{font-size:12px;font-weight:600;color:var(--coral-dk);}
.td-pill .td-icon{font-size:14px;}
.tracker-nav-btns{display:flex;gap:8px;flex-wrap:wrap;}
.tnav-btn{display:inline-flex;align-items:center;gap:5px;padding:7px 13px;border-radius:9px;background:var(--peach-mid);border:none;font-family:'DM Sans',sans-serif;font-size:12px;font-weight:600;color:var(--coral-dk);cursor:pointer;transition:background .2s;}
.tnav-btn:hover{background:var(--peach);}
.tnav-btn.accent{background:var(--coral-dk);color:#fff;}
.tnav-btn.accent:hover{background:var(--coral);}

/* MODAL */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:999;align-items:center;justify-content:center;}
.modal-bg.open{display:flex;}
.modal{background:var(--card);border-radius:16px;padding:28px;max-width:360px;width:90%;}
.modal h3{font-size:16px;font-weight:700;color:var(--text);margin-bottom:10px;}
.modal p{font-size:13px;color:var(--muted);margin-bottom:20px;line-height:1.6;}
.modal-actions{display:flex;gap:10px;}
.modal input{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;font-family:'DM Sans',sans-serif;font-size:13px;color:var(--text);background:var(--peach-lt);outline:none;margin-bottom:14px;}
.modal input:focus{border-color:var(--coral-lt);}

/* MOBILE */
@media(max-width:768px){
  .sb{transform:translateX(-100%);}
  .sb.open{transform:translateX(0);}
  .sb-overlay.open{display:block;}
  .main{margin-left:0;}
  .hamburger{display:block;}
  .dg1{grid-template-columns:repeat(2,1fr);}
  .dg2{grid-template-columns:1fr 1fr;}
  .goals-grid{grid-template-columns:1fr;}
  .goal-form-inline{grid-template-columns:1fr;}
  .profile-stats{grid-template-columns:repeat(2,1fr);}
  .content{padding:14px;}
  .topbar{padding:12px 14px;}
}
</style>
</head>
<body>

<div class="sb-overlay" id="sbOverlay" onclick="closeSidebar()"></div>

<aside class="sb" id="sidebar">
  <div class="sb-logo">
    <h1>My Planner</h1>
    <span id="sbTagline">Your personal space ✨</span>
  </div>
  <nav class="sb-nav">
    <div class="nav-sec" id="ns1">Main</div>
    <div class="ni active" onclick="showPage('tracker',this)"><span class="ni-icon">🗓</span><span id="ni-tracker">Weekly Tracker</span></div>
    <div class="ni" onclick="showPage('goals',this)"><span class="ni-icon">🎯</span><span id="ni-goals">My Goals</span></div>
    <div class="ni" onclick="showPage('notes',this)"><span class="ni-icon">📝</span><span id="ni-notes">My Notes</span></div>
    <div class="nav-sec" id="ns2">Insights</div>
    <div class="ni" onclick="showPage('stats',this)"><span class="ni-icon">📊</span><span id="ni-stats">My Stats</span></div>
    <div class="ni" onclick="showPage('missing',this)"><span class="ni-icon">⚠️</span><span id="ni-missing">Missed</span></div>
    <div class="ni" onclick="showPage('profile',this)"><span class="ni-icon">👤</span><span id="ni-profile">My Profile</span></div>
  </nav>
  <div class="sb-foot">
    <div class="lang-toggle">
      <button class="lang-btn active" onclick="setLang('en')">🇬🇧 EN</button>
      <button class="lang-btn" onclick="setLang('fr')">🇫🇷 FR</button>
    </div>
    <div class="user-chip" onclick="showPage('profile',document.querySelectorAll('.ni')[5])">
      <div class="av"><?= $initials ?></div>
      <div class="ui">
        <p id="sidebarName"><?= htmlspecialchars($userName) ?></p>
        <span id="sbAccount">Personal account</span>
      </div>
    </div>
    <button class="logout-btn" id="logoutBtn" onclick="doLogout()">Log out</button>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:12px;">
      <button class="hamburger" onclick="openSidebar()">☰</button>
      <div class="tb-left">
        <h2 id="pageHeading">Weekly Tracker</h2>
        <span id="todayStr"></span>
      </div>
    </div>
    <div id="weekNavBar" class="wk-nav">
      <button onclick="changeWeek(-1)">&#8592;</button>
      <span class="wk-label" id="wLabel"></span>
      <button onclick="changeWeek(1)">&#8594;</button>
    </div>
  </div>

  <div class="content">

    <!-- TRACKER PAGE -->
    <div class="page active" id="page-tracker">
      <!-- Duration & navigation bar -->
      <div class="tracker-duration-bar">
        <div class="td-info">
          <div class="td-pill"><span class="td-icon">📅</span><span id="trackerWeekLabel">This week</span></div>
          <div class="td-pill"><span class="td-icon">⏱</span><span id="trackerDayNum">Day — of 7</span></div>
          <div class="td-pill"><span class="td-icon">📆</span><span id="trackerDateRange">—</span></div>
        </div>
        <div class="tracker-nav-btns">
          <button class="tnav-btn" onclick="showPage('goals',document.querySelectorAll('.ni')[1])">🎯 My Goals</button>
          <button class="tnav-btn" onclick="showPage('notes',document.querySelectorAll('.ni')[2])">📝 My Notes</button>
          <button class="tnav-btn accent" onclick="showPage('stats',document.querySelectorAll('.ni')[3])">📊 View Stats</button>
        </div>
      </div>
      <div class="quote-bar">
        <p id="quoteText">"She believed she could, so she did."</p>
        <button id="quoteBtn" onclick="newQuote()">New quote ✨</button>
      </div>

      <div class="chart-card">
        <h3 id="chartTitle">Weekly Challenge Progress</h3>
        <div class="bar-chart" id="barChart"></div>
      </div>
      <div class="dg1" id="grid1"></div>
      <div class="dg2" id="grid2"></div>
    </div>

    <!-- GOALS PAGE -->
    <div class="page" id="page-goals">
      <div class="pg-title" id="goalPageTitle">My Goals</div>
      <div class="add-goal-form">
        <h3 id="addGoalTitle">🎯 Add a new goal</h3>
        <div class="goal-form-row">
          <div class="goal-form-field">
            <label id="colorLabel">Goal title</label>
            <input type="text" id="goalTitle" placeholder="e.g. Read 12 books, Run 100km...">
          </div>
          <div class="goal-form-inline">
            <div class="goal-form-field">
              <label>Target number</label>
              <input type="number" id="goalTarget" placeholder="e.g. 12" min="1">
            </div>
            <div class="goal-form-field">
              <label>Deadline (optional)</label>
              <input type="date" id="goalDeadline">
            </div>
          </div>
        </div>
        <div class="color-row">
          <label>Color:</label>
          <div class="color-dot selected" style="background:#d9614c" data-color="#d9614c" onclick="selectColor(this)"></div>
          <div class="color-dot" style="background:#4caf82" data-color="#4caf82" onclick="selectColor(this)"></div>
          <div class="color-dot" style="background:#3a86d4" data-color="#3a86d4" onclick="selectColor(this)"></div>
          <div class="color-dot" style="background:#9b59b6" data-color="#9b59b6" onclick="selectColor(this)"></div>
          <div class="color-dot" style="background:#e67e22" data-color="#e67e22" onclick="selectColor(this)"></div>
        </div>
        <button class="add-goal-btn" id="addGoalBtn" onclick="addGoal()">+ Add goal</button>
      </div>
      <div class="goals-grid" id="goalsGrid"></div>
    </div>

    <!-- NOTES PAGE -->
    <div class="page" id="page-notes">
      <div class="pg-title" id="notePageTitle">My Notes</div>
      <div class="notes-today">
        <h3 id="noteTodayTitle">Today's Note</h3>
        <textarea id="noteTodayTA" placeholder="Write your thoughts for today..."></textarea>
        <button class="save-note-btn" id="saveNoteBtn" onclick="saveNote()">Save note</button>
      </div>
      <div class="notes-history-toggle" onclick="toggleHistory()">
        <span>📚</span><span id="histLabel">See past notes ▾</span>
      </div>
      <div class="notes-history" id="notesHistory"></div>
    </div>

    <!-- STATS PAGE -->
    <div class="page" id="page-stats">
      <div class="pg-title" id="statsPageTitle">My Stats</div>
      <div class="line-chart-card">
        <h3 id="statsChartTitle">Completion Rate — Last 14 Days</h3>
        <div class="line-chart-sub" id="statsChartSub">Your daily challenge completion over the past 2 weeks</div>
        <svg class="line-chart-svg" id="statsLineChart" height="140" viewBox="0 0 700 140"></svg>
      </div>
      <div class="chart-card">
        <h3>Daily Bars</h3>
        <div class="bar-chart" id="statsChart" style="height:110px;"></div>
      </div>
    </div>

    <!-- PROFILE PAGE -->
    <div class="page" id="page-profile">
      <div class="profile-header">
        <div class="profile-av-wrap">
          <div class="profile-av" id="profileAvatar">
            <span id="profileInitials"><?= $initials ?></span>
            <img id="profileAvatarImg" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:50%;">
          </div>
          <button class="av-edit-btn" title="Change photo" onclick="document.getElementById('avatarInput').click()">📷</button>
          <button class="av-del-btn" id="avDelBtn" title="Remove photo" onclick="removeAvatar()">✕</button>
          <input type="file" id="avatarInput" accept="image/*" style="display:none" onchange="handleAvatarUpload(this)">
        </div>
        <div class="profile-info">
          <div class="profile-info-left">
            <h2 id="profileName"><?= htmlspecialchars($userName) ?></h2>
            <p id="profileEmail">—</p>
            <p id="profileSince" style="font-size:11px;opacity:.8;margin-top:3px;"></p>
          </div>
          <div class="profile-header-actions">
            <button class="ph-btn ph-btn-edit" onclick="openEditProfileModal()">✏️ Edit Profile</button>
            <button class="ph-btn ph-btn-delete" onclick="openDeleteModal()">🗑 Delete Account</button>
          </div>
        </div>
      </div>
      <!-- Goals card -->
      <div class="profile-goals-card">
        <div class="pgc-left">
          <div class="pgc-num" id="profileGoalsNum">—</div>
          <div class="pgc-info">
            <p>Active Goals</p>
            <span>Track your long-term objectives</span>
          </div>
        </div>
        <button class="pgc-btn" onclick="showPage('goals',document.querySelectorAll('.ni')[1])">View Goals →</button>
      </div>
    </div>

    <!-- MISSING CHALLENGES PAGE -->
    <div class="page" id="page-missing">
      <div class="mc-header">
        <div class="mc-header-left">
          <h3>⚠️ Missed Challenges</h3>
          <p>Challenges that passed their date without being completed</p>
        </div>
        <div class="mc-count" id="mcCount">—</div>
      </div>
      <div id="mcList"></div>
    </div>
    <div class="page page-stat-detail" id="page-stat-detail">
      <button class="stat-detail-back" onclick="showPage('profile',document.querySelectorAll('.ni')[5])">← Back to Profile</button>
      <!-- Hero -->
      <div class="sdd-hero">
        <div class="sdd-hero-num" id="sddNum">—</div>
        <div class="sdd-hero-info">
          <h2 id="sddTitle">—</h2>
          <p id="sddSubtitle">—</p>
        </div>
      </div>
      <!-- 3 boxes -->
      <div class="sdd-boxes" id="sddBoxes"></div>
      <!-- Progress bars -->
      <div class="sdd-progress-wrap" id="sddProgress"></div>
      <!-- Tip -->
      <div class="sdd-tip" id="sddTip"></div>
      <!-- Navigation -->
      <div class="sdd-nav">
        <button class="sdd-nav-btn primary" onclick="showPage('tracker',document.querySelectorAll('.ni')[0])">🗓 Go to Tracker</button>
        <button class="sdd-nav-btn" onclick="showPage('stats',document.querySelectorAll('.ni')[3])">📊 Full Stats</button>
        <button class="sdd-nav-btn" onclick="showPage('goals',document.querySelectorAll('.ni')[1])">🎯 My Goals</button>
        <button class="sdd-nav-btn" onclick="showPage('notes',document.querySelectorAll('.ni')[2])">📝 My Notes</button>
      </div>
    </div>

  </div>
</main>

<!-- EDIT CHALLENGE MODAL -->
<div class="modal-bg" id="editModal">
  <div class="modal">
    <h3 id="editModalTitle">Edit challenge</h3>
    <input type="text" id="editInput" placeholder="New title...">
    <div class="modal-actions">
      <button class="btn-save" onclick="confirmEdit()" id="editSaveBtn">Save</button>
      <button style="background:none;border:1px solid var(--border);color:var(--muted);border-radius:10px;padding:10px 18px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:600;font-size:13px;" onclick="closeModal('editModal')" id="editCancelBtn">Cancel</button>
    </div>
  </div>
</div>

<!-- DELETE ACCOUNT MODAL -->
<div class="modal-bg" id="deleteModal">
  <div class="modal">
    <h3 id="deleteModalTitle">Delete account</h3>
    <p id="deleteModalText">This will permanently delete your account and all your data. This cannot be undone.</p>
    <div class="modal-actions">
      <button class="btn-danger" onclick="confirmDeleteAccount()" id="confirmDeleteBtn">Yes, delete</button>
      <button class="btn-save" onclick="closeModal('deleteModal')" id="cancelDeleteBtn">Cancel</button>
    </div>
  </div>
</div>

<!-- EDIT PROFILE MODAL -->
<div class="modal-bg" id="editProfileModal">
  <div class="modal" style="max-width:420px;width:94%;">
    <h3 style="margin-bottom:18px;" id="editAccountTitle">Edit my account</h3>
    <!-- Photo section -->
    <div style="display:flex;align-items:center;gap:14px;background:var(--peach-lt);border-radius:12px;padding:12px 14px;margin-bottom:18px;">
      <div id="epAvPreview" style="width:52px;height:52px;border-radius:50%;background:var(--peach);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:18px;color:var(--coral-dk);overflow:hidden;flex-shrink:0;"></div>
      <div style="flex:1;">
        <div style="font-size:12px;font-weight:700;color:var(--text);margin-bottom:6px;">Profile photo</div>
        <div style="display:flex;gap:7px;">
          <button onclick="document.getElementById('avatarInput').click()" style="font-size:11px;font-weight:600;color:var(--coral-dk);background:var(--peach-mid);border:none;border-radius:8px;padding:5px 11px;cursor:pointer;">📷 Change photo</button>
          <button id="epDelPhotoBtn" onclick="removeAvatar();updateEpPreview();" style="font-size:11px;font-weight:600;color:#c0392b;background:#fdf0ee;border:1px solid #f5c6c0;border-radius:8px;padding:5px 11px;cursor:pointer;display:none;">✕ Remove photo</button>
        </div>
      </div>
    </div>
    <div class="pf-field"><label id="pfLabelName">Name</label><input type="text" id="pfName" placeholder="Your name"></div>
    <div class="pf-field"><label id="pfLabelEmail">Email</label><input type="email" id="pfEmail" placeholder="your@email.com"></div>
    <div class="pf-field"><label id="pfLabelPass">New password (leave blank to keep)</label><input type="password" id="pfPass" placeholder="••••••••"></div>
    <div class="pf-msg" id="pfMsg"></div>
    <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;">
      <button class="btn-save" id="saveProfileBtn" onclick="saveProfile()">Save changes</button>
      <button style="background:none;border:1px solid var(--border);color:var(--muted);border-radius:10px;padding:10px 18px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:600;font-size:13px;" onclick="closeModal('editProfileModal')">Cancel</button>
      <button class="btn-danger" id="deleteAccountBtn" style="margin-left:auto;" onclick="closeModal('editProfileModal');openDeleteModal()">Delete account</button>
    </div>
  </div>
</div>

<script>
// ── LANGUAGE ──
const T = {
  en: {
    tagline:'Your personal space ✨', ns1:'Main', ns2:'Insights',
    niTracker:'Weekly Tracker', niGoals:'My Goals', niNotes:'My Notes', niStats:'My Stats', niMissing:'Missed', niProfile:'My Profile',
    account:'Personal account', logout:'Log out',
    quoteBtn:'New quote ✨', chartTitle:'Weekly Challenge Progress',
    weekCompletion:'Week Completion', done:'Done', remaining:'Remaining', bestDay:'Best Day',
    thisWeek:'this week', toComplete:'to complete', complete:'complete', of:'of',
    goalPageTitle:'My Goals', addGoalTitle:'Add a new goal', colorLabel:'Color:', addGoalBtn:'+ Add goal',
    goalTitlePh:'What\'s your goal? e.g. Read 12 books', goalTargetPh:'Target number (e.g. 12)',
    target:'Target', daysLeft:'days left', remove:'Remove',
    notePageTitle:'My Notes', noteTodayTitle:'Today\'s Note', noteTodayPh:'Write your thoughts for today...',
    saveNote:'Save note', saved:'Saved ✓', seePast:'See past notes ▾', hidePast:'Hide past notes ▴', noPast:'No past notes yet.',
    statsPageTitle:'My Stats', totalDone:'Total Challenges Completed', outOf:'out of', total:'total',
    avgCompletion:'Average Daily Completion', acrossAll:'across all tracked days', noData:'No data yet.',
    profileTitle:'My Profile', memberSince:'Member since ', doneLbl:'Done', missingLbl:'Missing',
    successRate:'Success rate', goalsLbl:'Goals',
    editAccount:'Edit my account', nameLabel:'Name', emailLabel:'Email', passLabel:'New password (leave blank to keep)',
    saveChanges:'Save changes', deleteAccount:'Delete account',
    changesSaved:'Changes saved!', fillFields:'Please fill in all fields.', errorTxt:'Error.',
    editChallenge:'Edit challenge', save:'Save', cancel:'Cancel',
    deleteTitle:'Delete account', deleteText:'This will permanently delete your account and all your data. This cannot be undone.',
    yesDelete:'Yes, delete', noChallenge:'No challenges yet', addChallenge:'Add a challenge...', myChallenge:'My Challenges', goal:'GOAL',
    quotes:['"She believed she could, so she did."','"Progress, not perfection."','"One day at a time."','"Small steps every day."','"Done is better than perfect."','"Dream big, work hard, stay focused."','"You got this!"','"Bloom where you are planted."'],
    days:['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
    daysh:['Sun','Mon','Tue','Wed','Thu','Fri','Sat'],
    months:['January','February','March','April','May','June','July','August','September','October','November','December'],
  },
  fr: {
    tagline:'Ton espace personnel ✨', ns1:'Menu', ns2:'Analyse',
    niTracker:'Suivi hebdo', niGoals:'Mes Objectifs', niNotes:'Mes Notes', niStats:'Mes Stats', niMissing:'Manqués', niProfile:'Mon Profil',
    account:'Compte personnel', logout:'Se déconnecter',
    quoteBtn:'Nouvelle citation ✨', chartTitle:'Progression hebdomadaire',
    weekCompletion:'Complétion', done:'Fait', remaining:'Restant', bestDay:'Meilleur jour',
    thisWeek:'cette semaine', toComplete:'à compléter', complete:'complet', of:'sur',
    goalPageTitle:'Mes Objectifs', addGoalTitle:'Ajouter un objectif', colorLabel:'Couleur:', addGoalBtn:'+ Ajouter',
    goalTitlePh:'Quel est ton objectif ?', goalTargetPh:'Cible (ex: 12)',
    target:'Cible', daysLeft:'jours restants', remove:'Supprimer',
    notePageTitle:'Mes Notes', noteTodayTitle:"Note d'aujourd'hui", noteTodayPh:'Écris tes pensées du jour...',
    saveNote:'Enregistrer', saved:'Enregistré ✓', seePast:'Voir les notes passées ▾', hidePast:'Masquer ▴', noPast:'Aucune note passée.',
    statsPageTitle:'Mes Statistiques', totalDone:'Challenges complétés', outOf:'sur', total:'total',
    avgCompletion:'Complétion quotidienne moyenne', acrossAll:'sur tous les jours suivis', noData:'Pas encore de données.',
    profileTitle:'Mon Profil', memberSince:'Membre depuis ', doneLbl:'Fait', missingLbl:'Manquants',
    successRate:'Taux de succès', goalsLbl:'Objectifs',
    editAccount:'Modifier mon compte', nameLabel:'Nom', emailLabel:'Email', passLabel:'Nouveau mot de passe (laisser vide pour garder)',
    saveChanges:'Enregistrer', deleteAccount:'Supprimer le compte',
    changesSaved:'Modifications enregistrées !', fillFields:'Remplis tous les champs.', errorTxt:'Erreur.',
    editChallenge:'Modifier le challenge', save:'Enregistrer', cancel:'Annuler',
    deleteTitle:'Supprimer le compte', deleteText:'Cela supprimera définitivement votre compte et toutes vos données.',
    yesDelete:'Oui, supprimer', noChallenge:'Aucun challenge', addChallenge:'Ajouter...', myChallenge:'Mes challenges', goal:'OBJECTIF',
    quotes:['"Elle a cru qu\'elle pouvait, alors elle l\'a fait."','"Progrès, pas perfection."','"Un jour à la fois."','"De petits pas chaque jour."','"Fait vaut mieux que parfait."','"Grands rêves, travail acharné."','"Tu peux le faire !"','"Fleuris là où tu es plantée."'],
    days:['Dimanche','Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi'],
    daysh:['Dim','Lun','Mar','Mer','Jeu','Ven','Sam'],
    months:['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'],
  }
};

let lang = localStorage.getItem('lang') || 'en';
let weekOffset = 0, weekData = {}, editingId = null, selectedColor = '#d9614c', histOpen = false;

function tx(k) { return T[lang][k] || T.en[k]; }

function setLang(l) {
  lang = l;
  localStorage.setItem('lang', l);
  document.querySelectorAll('.lang-btn').forEach((b,i)=>b.classList.toggle('active', (i===0&&l==='en')||(i===1&&l==='fr')));
  applyLang();
  renderTracker();
}

function applyLang() {
  const s = id => document.getElementById(id);
  s('sbTagline').textContent=tx('tagline');
  s('ns1').textContent=tx('ns1'); s('ns2').textContent=tx('ns2');
  s('ni-tracker').textContent=tx('niTracker'); s('ni-goals').textContent=tx('niGoals');
  s('ni-notes').textContent=tx('niNotes'); s('ni-stats').textContent=tx('niStats');
  s('ni-missing').textContent=tx('niMissing'); s('ni-profile').textContent=tx('niProfile'); s('sbAccount').textContent=tx('account');
  s('logoutBtn').textContent=tx('logout'); s('quoteBtn').textContent=tx('quoteBtn');
  s('chartTitle').textContent=tx('chartTitle'); s('goalPageTitle').textContent=tx('goalPageTitle');
  s('addGoalTitle').textContent=tx('addGoalTitle'); s('colorLabel').textContent=tx('colorLabel');
  s('addGoalBtn').textContent=tx('addGoalBtn'); s('notePageTitle').textContent=tx('notePageTitle');
  s('noteTodayTitle').textContent=tx('noteTodayTitle'); s('noteTodayTA').placeholder=tx('noteTodayPh');
  s('goalTitle').placeholder=tx('goalTitlePh'); s('goalTarget').placeholder=tx('goalTargetPh');
  s('saveNoteBtn').textContent=tx('saveNote'); s('histLabel').textContent=histOpen?tx('hidePast'):tx('seePast');
  s('statsPageTitle').textContent=tx('statsPageTitle'); s('statsChartTitle').textContent='';
  s('editAccountTitle').textContent=tx('editAccount'); s('pfLabelName').textContent=tx('nameLabel');
  s('pfLabelEmail').textContent=tx('emailLabel'); s('pfLabelPass').textContent=tx('passLabel');
  s('saveProfileBtn').textContent=tx('saveChanges'); s('deleteAccountBtn').textContent=tx('deleteAccount');
  s('editModalTitle').textContent=tx('editChallenge'); s('editSaveBtn').textContent=tx('save');
  s('editCancelBtn').textContent=tx('cancel'); s('deleteModalTitle').textContent=tx('deleteTitle');
  s('deleteModalText').textContent=tx('deleteText'); s('confirmDeleteBtn').textContent=tx('yesDelete');
  s('cancelDeleteBtn').textContent=tx('cancel');
  const now=new Date();
  s('todayStr').textContent=`${tx('days')[now.getDay()]}, ${tx('months')[now.getMonth()]} ${now.getDate()} ${now.getFullYear()}`;
}

// ── UTILS ──
function todayStr(){const d=new Date();return`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;}
function getWindow(){
  const today=new Date();today.setHours(0,0,0,0);
  // Find most recent Saturday (day 6)
  const dow=today.getDay(); // 0=Sun,6=Sat
  const diffToSat=dow===6?0:dow+1; // days since last Saturday
  const sat=new Date(today);sat.setDate(today.getDate()-diffToSat);
  // If today is Friday (5), show next week already
  if(dow===5&&weekOffset===0){sat.setDate(sat.getDate()+7);}
  sat.setDate(sat.getDate()+weekOffset*7);
  return Array.from({length:7},(_,i)=>{const d=new Date(sat);d.setDate(sat.getDate()+i);return d;});
}
function dkey(d){return`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;}
function isToday(d){return dkey(d)===todayStr();}
async function post(action,body={}){const fd=new FormData();fd.append('action',action);for(const[k,v]of Object.entries(body))fd.append(k,v);return(await fetch('api.php',{method:'POST',body:fd})).json();}
async function get(action,params={}){return(await fetch(`api.php?${new URLSearchParams({action,...params})}`)).json();}

// ── SIDEBAR MOBILE ──
function openSidebar(){document.getElementById('sidebar').classList.add('open');document.getElementById('sbOverlay').classList.add('open');}
function closeSidebar(){document.getElementById('sidebar').classList.remove('open');document.getElementById('sbOverlay').classList.remove('open');}

// ── MODALS ──
function closeModal(id){document.getElementById(id).classList.remove('open');}
function openEditModal(id,title){editingId=id;document.getElementById('editInput').value=title;document.getElementById('editModal').classList.add('open');}
async function confirmEdit(){const title=document.getElementById('editInput').value.trim();if(!title||!editingId)return;await post('edit_challenge',{id:editingId,title});closeModal('editModal');renderTracker();}
function openDeleteModal(){document.getElementById('deleteModal').classList.add('open');}
async function confirmDeleteAccount(){const r=await post('delete_account');if(r.success)window.location.href='index.php';}

function openEditProfileModal(){
  updateEpPreview();
  document.getElementById('editProfileModal').classList.add('open');
}
function updateEpPreview(){
  const stored=localStorage.getItem(avatarKey());
  const prev=document.getElementById('epAvPreview');
  const delBtn=document.getElementById('epDelPhotoBtn');
  if(stored){
    prev.innerHTML=`<img src="${stored}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
    if(delBtn)delBtn.style.display='';
  } else {
    prev.textContent='<?= $initials ?>';
    if(delBtn)delBtn.style.display='none';
  }
}

// ── TRACKER ──
async function renderTracker(){
  const days=getWindow(), start=dkey(days[0]), end=dkey(days[6]);
  const ws=days[0], we=days[6];
  const wLabel=ws.getMonth()===we.getMonth()?`${tx('months')[ws.getMonth()]} ${ws.getDate()}–${we.getDate()}`:`${tx('months')[ws.getMonth()]} ${ws.getDate()} – ${tx('months')[we.getMonth()]} ${we.getDate()}`;
  document.getElementById('wLabel').textContent=wLabel;
  // Duration bar
  const todayDay=new Date().getDay();
  const dayOfWeekLabel=tx('days')[todayDay];
  const dayNum=((todayDay-1+7)%7)+1; // Mon=1...Sun=7
  document.getElementById('trackerWeekLabel').textContent=weekOffset===0?'This week':weekOffset<0?`${Math.abs(weekOffset)} week${Math.abs(weekOffset)>1?'s':''} ago`:`In ${weekOffset} week${weekOffset>1?'s':''}`;
  document.getElementById('trackerDayNum').textContent=weekOffset===0?`${dayOfWeekLabel} · Day ${dayNum}/7`:`7 days`;
  document.getElementById('trackerDateRange').textContent=wLabel;
  const resp=await get('get_week_challenges',{start,end});
  weekData={};days.forEach(d=>weekData[dkey(d)]=[]);
  if(resp.data)resp.data.forEach(c=>{if(weekData[c.date])weekData[c.date].push(c);});
  let totalAll=0,doneAll=0;
  days.forEach(d=>{const chs=weekData[dkey(d)]||[];totalAll+=chs.length;doneAll+=chs.filter(c=>c.done==1).length;});
  const weekPct=totalAll>0?Math.round(doneAll/totalAll*100):0;
  let bestDay=days[0],bestPct=0;
  days.forEach(d=>{const chs=weekData[dkey(d)]||[];const p=chs.length>0?Math.round(chs.filter(c=>c.done==1).length/chs.length*100):0;if(p>bestPct){bestPct=p;bestDay=d;}});

  document.getElementById('barChart').innerHTML=days.map(d=>{const chs=weekData[dkey(d)]||[];const pct=chs.length>0?Math.round(chs.filter(c=>c.done==1).length/chs.length*100):0;const h=Math.max(3,Math.round(pct/100*80));return`<div class="bc"><div class="bpct">${pct}%</div><div class="bbar${isToday(d)?' tb':''}" style="height:${h}px"></div><div class="bday">${tx('daysh')[d.getDay()]}</div></div>`;}).join('');
  renderDayCards(days.slice(0,4),'grid1');renderDayCards(days.slice(4,7),'grid2');
}

function renderDayCards(days,gridId){
  const grid=document.getElementById(gridId);grid.innerHTML='';
  days.forEach(d=>{
    const key=dkey(d),tod=isToday(d),chs=weekData[key]||[];
    const done=chs.filter(c=>c.done==1).length,pct=chs.length>0?Math.round(done/chs.length*100):0;
    const circ=2*Math.PI*22,offset=circ-(pct/100)*circ;
    const card=document.createElement('div');card.className=`dc${tod?' today':''}`;
    const rows=chs.map(c=>`<div class="trow${c.done==1?' done':''}" id="cr-${c.id}">
      <input type="checkbox" ${c.done==1?'checked':''} onchange="toggleChallenge(${c.id},this.checked)">
      <label>${c.title}</label>
      <div class="ch-actions">
        <button class="ch-btn" onclick="openEditModal(${c.id},'${c.title.replace(/'/g,"\\'").replace(/"/g,'&quot;')}')">✏️</button>
        <button class="ch-btn" onclick="deleteChallenge(${c.id})">✕</button>
      </div></div>`).join('');
    card.innerHTML=`<div class="dh${tod?' th':''}"><div class="dh-name">${tx('days')[d.getDay()]}</div><div class="dh-date">${key}</div></div>
      <div class="db"><div class="tlbl">${tx('myChallenge')}</div>
      <div id="chs-${key}">${rows||`<div style="font-size:11px;color:var(--muted);padding:4px 0;">${tx('noChallenge')}</div>`}</div>
      <div class="add-row"><input type="text" id="inp-${key}" placeholder="${tx('addChallenge')}" onkeydown="if(event.key==='Enter')addChallenge('${key}')"><button onclick="addChallenge('${key}')">+</button></div>
      <div class="ring-sec"><div class="rl">${tx('goal')}</div>
      <svg class="pr" width="54" height="54" viewBox="0 0 54 54"><circle class="prt" cx="27" cy="27" r="22"/><circle class="prf${tod?' tr':''}" cx="27" cy="27" r="22" stroke-dasharray="${circ.toFixed(1)}" stroke-dashoffset="${offset.toFixed(1)}"/></svg>
      <div class="rp">${pct}%</div><div class="rs">${tx('complete')}</div></div></div>`;
    grid.appendChild(card);
  });
}

async function addChallenge(date){const inp=document.getElementById('inp-'+date);const title=inp.value.trim();if(!title)return;inp.value='';await post('add_challenge',{title,date});renderTracker();}
async function toggleChallenge(id,done){await post('toggle_challenge',{id,done:done?1:0});renderTracker();}
async function deleteChallenge(id){await post('delete_challenge',{id});renderTracker();}
function changeWeek(dir){weekOffset+=dir;renderTracker();}

// ── GOALS ──
function selectColor(el){document.querySelectorAll('.color-dot').forEach(d=>d.classList.remove('selected'));el.classList.add('selected');selectedColor=el.dataset.color;}

async function renderGoals(){
  const resp=await get('get_goals');const goals=resp.data||[];
  const grid=document.getElementById('goalsGrid');
  if(!goals.length){grid.innerHTML=`<div style="font-size:13px;color:var(--muted);">No goals yet!</div>`;return;}
  grid.innerHTML=goals.map(g=>{
    const pct=g.target>0?Math.min(100,Math.round(g.progress/g.target*100)):0;
    const color=g.color||'#d9614c';
    const daysLeft=g.deadline?Math.ceil((new Date(g.deadline)-new Date())/(1000*60*60*24)):null;
    const urgency=daysLeft!==null?(daysLeft<7?'color:#e74c3c':daysLeft<30?'color:#e67e22':'color:var(--muted)'):'color:var(--muted)';
    return`<div class="goal-card">
      <div class="goal-card-bar" style="background:${color}"></div>
      <div class="goal-pct" style="color:${color}">${pct}%</div>
      <h4>${g.title}</h4>
      ${g.deadline?`<div class="goal-deadline" style="${urgency}">📅 ${g.deadline}${daysLeft!==null?' · '+daysLeft+' '+tx('daysLeft'):''}</div>`:''}
      <div class="progress-bar-wrap"><div class="progress-bar-fill" style="width:${pct}%;background:${color}"></div></div>
      <div class="goal-meta"><span>${g.progress} / ${g.target}</span><span>${tx('target')}: ${g.target}</span></div>
      <div class="goal-input-row">
        <input type="range" min="0" max="${g.target}" value="${g.progress}" style="accent-color:${color}" oninput="this.nextElementSibling.textContent=this.value" onchange="updateGoal(${g.id},this.value)">
        <span style="color:${color}">${g.progress}</span>
      </div>
      <span class="goal-del" onclick="deleteGoal(${g.id})">✕ ${tx('remove')}</span>
    </div>`;
  }).join('');
}

async function addGoal(){
  const title=document.getElementById('goalTitle').value.trim();
  const target=parseInt(document.getElementById('goalTarget').value)||100;
  const deadline=document.getElementById('goalDeadline').value||'';
  if(!title)return;
  document.getElementById('goalTitle').value='';document.getElementById('goalTarget').value='';document.getElementById('goalDeadline').value='';
  await post('add_goal',{title,target,deadline,color:selectedColor});renderGoals();
}
async function updateGoal(id,progress){await post('update_goal_progress',{id,progress});renderGoals();}
async function deleteGoal(id){await post('delete_goal',{id});renderGoals();}

// ── NOTES ──
async function renderNotes(){
  const resp=await get('get_note',{date:todayStr()});
  document.getElementById('noteTodayTA').value=resp.content||'';
  document.getElementById('notesHistory').dataset.loaded='';
  histOpen=false;document.getElementById('notesHistory').classList.remove('open');
  document.getElementById('histLabel').textContent=tx('seePast');
}

async function saveNote(){
  const content=document.getElementById('noteTodayTA').value;
  await post('save_note',{date:todayStr(),content});
  const btn=document.getElementById('saveNoteBtn');
  btn.textContent=tx('saved');
  setTimeout(()=>btn.textContent=tx('saveNote'),1500);
}

async function toggleHistory(){
  histOpen=!histOpen;
  const hist=document.getElementById('notesHistory');
  hist.classList.toggle('open',histOpen);
  document.getElementById('histLabel').textContent=histOpen?tx('hidePast'):tx('seePast');
  if(histOpen&&!hist.dataset.loaded){
    hist.dataset.loaded='1';
    const resp=await get('get_all_notes');
    const notes=(resp.data||[]).filter(n=>n.date!==todayStr());
    hist.innerHTML=notes.length?notes.map(n=>`<div class="note-hist-card"><h4>${n.date}</h4><p>${n.content}</p></div>`).join(''):`<div style="font-size:13px;color:var(--muted);">${tx('noPast')}</div>`;
  }
}

// ── STATS ──
async function renderStats(){
  const resp=await get('get_stats');const data=resp.data||[];
  const recent=data.slice(0,14).reverse();

  // --- SVG Line Chart ---
  const svgEl=document.getElementById('statsLineChart');
  if(!recent.length){svgEl.innerHTML=`<text x="350" y="70" text-anchor="middle" font-size="13" fill="#a87060">No data yet.</text>`;
  } else {
    const W=700,H=120,padL=36,padR=12,padT=10,padB=28;
    const pts=recent.map((r,i)=>{
      const pct=r.total>0?Math.round(parseInt(r.done_count)/parseInt(r.total)*100):0;
      const x=padL+(i/(recent.length-1||1))*(W-padL-padR);
      const y=padT+(1-pct/100)*(H-padT-padB);
      return{x,y,pct,date:r.date,done:r.done_count,total:r.total};
    });
    // area fill path
    const linePts=pts.map(p=>`${p.x.toFixed(1)},${p.y.toFixed(1)}`).join(' ');
    const areaPath=`M${pts[0].x.toFixed(1)},${(H-padB).toFixed(1)} `+pts.map(p=>`L${p.x.toFixed(1)},${p.y.toFixed(1)}`).join(' ')+` L${pts[pts.length-1].x.toFixed(1)},${(H-padB).toFixed(1)} Z`;
    // y-axis lines
    const gridLines=[0,25,50,75,100].map(v=>{
      const y=(padT+(1-v/100)*(H-padT-padB)).toFixed(1);
      return`<line x1="${padL}" y1="${y}" x2="${W-padR}" y2="${y}" stroke="var(--border)" stroke-width="1"/>
             <text x="${(padL-4)}" y="${parseFloat(y)+4}" text-anchor="end" font-size="9" fill="var(--muted)">${v}%</text>`;
    }).join('');
    // x-axis labels (show every 2nd)
    const xLabels=pts.map((p,i)=>{
      if(i%2!==0)return'';
      const d=new Date(p.date);
      const lbl=`${d.getDate()}/${d.getMonth()+1}`;
      return`<text x="${p.x.toFixed(1)}" y="${H}" text-anchor="middle" font-size="9" fill="var(--muted)">${lbl}</text>`;
    }).join('');
    // dots with tooltips
    const dots=pts.map(p=>`<circle class="lc-point" cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="4"><title>${p.date}: ${p.pct}% (${p.done}/${p.total})</title></circle>`).join('');
    svgEl.innerHTML=`
      <defs><linearGradient id="lcGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="var(--coral-lt)" stop-opacity=".35"/><stop offset="100%" stop-color="var(--coral-lt)" stop-opacity="0"/></linearGradient></defs>
      ${gridLines}
      <path d="${areaPath}" fill="url(#lcGrad)"/>
      <polyline points="${linePts}" fill="none" stroke="var(--coral-dk)" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>
      ${dots}${xLabels}`;
  }

  // --- Bar chart (keep) ---
  document.getElementById('statsChart').innerHTML=recent.length?recent.map(r=>{const pct=r.total>0?Math.round(parseInt(r.done_count)/parseInt(r.total)*100):0;const h=Math.max(3,Math.round(pct/100*100));const d=new Date(r.date);return`<div class="bc"><div class="bpct">${pct}%</div><div class="bbar${r.date===todayStr()?' tb':''}" style="height:${h}px"></div><div class="bday">${tx('daysh')[d.getDay()]}</div></div>`;}).join(''):`<div style="font-size:13px;color:var(--muted);padding:10px;">${tx('noData')}</div>`;
}

// ── PROFILE ──
async function renderProfile(){
  const r=await get('get_profile_stats');
  document.getElementById('profileName').textContent=r.name||'';
  document.getElementById('profileEmail').textContent=r.email||'';
  document.getElementById('sidebarName').textContent=r.name||'';
  document.getElementById('pfName').value=r.name||'';
  document.getElementById('pfEmail').value=r.email||'';
  document.getElementById('profileGoalsNum').textContent=r.total_goals||0;
  if(r.member_since){const d=new Date(r.member_since);document.getElementById('profileSince').textContent=tx('memberSince')+d.toLocaleDateString();}
}

function openStatDetail(type,done,total,missing,rate){
  const donePct = rate;
  const missPct = total>0?Math.round(missing/total*100):0;

  // Fetch this week's data for weekly summary
  const days=getWindow();
  const start=dkey(days[0]),end=dkey(days[6]);

  get('get_week_challenges',{start,end}).then(resp=>{
    const wData={};days.forEach(d=>wData[dkey(d)]=[]);
    if(resp.data)resp.data.forEach(c=>{if(wData[c.date])wData[c.date].push(c);});
    let wTotal=0,wDone=0,wMissed=0;
    days.forEach(d=>{const chs=wData[dkey(d)]||[];wTotal+=chs.length;wDone+=chs.filter(c=>c.done==1).length;});
    const today=new Date();today.setHours(23,59,59,999);
    days.forEach(d=>{if(d<=today){const chs=wData[dkey(d)]||[];wMissed+=chs.filter(c=>c.done!=1).length;}});
    const wRate=wTotal>0?Math.round(wDone/wTotal*100):0;
    const wRemain=wTotal-wDone;

    let hero='',color='',emoji='',title='',subtitle='',tip='';
    if(type==='done'){
      color='#4caf82';emoji='✅';title='Challenges Done';subtitle='How many you completed this week vs all time.';
      hero=`<div style="font-size:52px;font-weight:700;color:#fff;line-height:1;">${wDone}<span style="font-size:20px;opacity:.7;">/${wTotal}</span></div>
            <div style="font-size:13px;color:rgba(255,255,255,.8);margin-top:6px;">this week · ${done} all time</div>`;
      tip=wDone>=wTotal&&wTotal>0?'🏆 Perfect week! All challenges done.':wDone===0?'💪 No completions yet — start today!':'👍 Keep going, you\'re making progress!';
    } else if(type==='missing'){
      color='#e74c3c';emoji='⚠️';title='Challenges Missed';subtitle='Challenges that passed without being completed.';
      hero=`<div style="font-size:52px;font-weight:700;color:#fff;line-height:1;">${wMissed}<span style="font-size:20px;opacity:.7;"> this week</span></div>
            <div style="font-size:13px;color:rgba(255,255,255,.8);margin-top:6px;">${missing} total missed since the start</div>`;
      tip=wMissed===0?'🎉 No missed challenges this week!':'💡 Don\'t worry — head to the tracker and check off what you can still do.';
    } else {
      color='var(--coral-dk)';emoji='📈';title='Success Rate';subtitle='Your completion rate this week vs overall.';
      hero=`<div style="font-size:52px;font-weight:700;color:#fff;line-height:1;">${wRate}%<span style="font-size:16px;opacity:.7;"> this week</span></div>
            <div style="font-size:13px;color:rgba(255,255,255,.8);margin-top:6px;">${rate}% overall success rate</div>`;
      tip=wRate>=80?'🏆 Excellent week! Keep it up!':wRate>=50?'📈 Good progress — aim for 80%+.':'💪 Every challenge counts — stay consistent!';
    }

    document.getElementById('sddProgress').innerHTML=`
      <div style="background:${color};border-radius:16px;padding:22px 24px;margin-bottom:16px;color:#fff;">
        <div style="font-size:11px;font-weight:700;opacity:.8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px;">${emoji} ${title}</div>
        ${hero}
      </div>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px;">
        <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:16px;text-align:center;">
          <div style="font-size:28px;font-weight:700;color:#4caf82;">${wDone}</div>
          <div style="font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-top:3px;">Done ✓</div>
        </div>
        <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:16px;text-align:center;">
          <div style="font-size:28px;font-weight:700;color:#e74c3c;">${wMissed}</div>
          <div style="font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-top:3px;">Missed ✗</div>
        </div>
        <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:16px;text-align:center;">
          <div style="font-size:28px;font-weight:700;color:var(--coral-dk);">${wRemain}</div>
          <div style="font-size:10px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-top:3px;">Remaining</div>
        </div>
      </div>
      <div style="background:var(--peach-mid);border-radius:12px;height:12px;overflow:hidden;margin-bottom:6px;">
        <div style="height:100%;width:${wRate}%;background:var(--coral-dk);border-radius:12px;transition:width .6s;"></div>
      </div>
      <div style="font-size:11px;color:var(--muted);text-align:right;">${wRate}% this week</div>`;

    document.getElementById('sddNum').textContent='';
    document.getElementById('sddTitle').textContent='';
    document.getElementById('sddSubtitle').textContent=subtitle;
    document.getElementById('sddBoxes').innerHTML='';
    document.getElementById('sddTip').innerHTML=`<strong>${tip}</strong>`;

    showPage('stat-detail',null);
    document.querySelectorAll('.ni')[5].classList.add('active');
  });
}

// ── MISSING CHALLENGES ──
async function renderMissing(){
  const today=todayStr();
  // Use get_stats to get dates, but we need full list — use a custom fetch
  const resp=await fetch(`api.php?${new URLSearchParams({action:'get_missing_list',today})}`).then(r=>r.json());
  const list=resp.data||[];
  document.getElementById('mcCount').textContent=list.length;
  const el=document.getElementById('mcList');
  if(!list.length){
    el.innerHTML=`<div class="mc-empty"><div class="mc-empty-icon">🎉</div><p>No missed challenges!</p><span>Everything is on track — well done.</span></div>`;
    return;
  }
  // Group by date
  const groups={};
  list.forEach(c=>{if(!groups[c.date])groups[c.date]=[];groups[c.date].push(c);});
  el.innerHTML=Object.keys(groups).sort((a,b)=>b.localeCompare(a)).map(date=>{
    const d=new Date(date);
    const label=`${tx('days')[d.getDay()]} ${d.getDate()} ${tx('months')[d.getMonth()]}`;
    const items=groups[date].map(c=>`
      <div class="mc-item" id="mc-${c.id}">
        <span class="mc-item-title">${c.title}</span>
        <span class="mc-item-date">${date}</span>
        <button class="mc-done-btn" onclick="markMissingDone(${c.id})">Mark done ✓</button>
      </div>`).join('');
    return`<div class="mc-group"><div class="mc-group-date">${label}</div>${items}</div>`;
  }).join('');
}

async function markMissingDone(id){
  await post('toggle_challenge',{id,done:1});
  const el=document.getElementById('mc-'+id);
  if(el){el.style.opacity='0';el.style.transition='opacity .3s';setTimeout(()=>{el.remove();const remaining=document.querySelectorAll('.mc-item').length;document.getElementById('mcCount').textContent=remaining;if(!remaining)renderMissing();},300);}
}


  const name=document.getElementById('pfName').value.trim();
  const email=document.getElementById('pfEmail').value.trim();
  const pass=document.getElementById('pfPass').value;
  const msg=document.getElementById('pfMsg');
  if(!name||!email){msg.textContent=tx('fillFields');msg.className='pf-msg err';return;}
  const r=await post('update_profile',{name,email,password:pass});
  if(r.success){msg.textContent=tx('changesSaved');msg.className='pf-msg ok';document.getElementById('profileName').textContent=r.name;document.getElementById('sidebarName').textContent=r.name;document.getElementById('pfPass').value='';setTimeout(()=>closeModal('editProfileModal'),1000);}
  else{msg.textContent=r.message||tx('errorTxt');msg.className='pf-msg err';}
}

// ── PAGES ──
const pageHeadings={tracker:'niTracker',goals:'niGoals',notes:'niNotes',stats:'niStats',missing:'niMissing',profile:'niProfile','stat-detail':'niProfile'};
function showPage(name,el){
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.querySelectorAll('.ni').forEach(n=>n.classList.remove('active'));
  document.getElementById('page-'+name).classList.add('active');
  if(el)el.classList.add('active');
  document.getElementById('pageHeading').textContent=tx(pageHeadings[name]||'niTracker');
  document.getElementById('weekNavBar').style.display=name==='tracker'?'flex':'none';
  closeSidebar();
  if(name==='tracker')renderTracker();
  if(name==='goals')renderGoals();
  if(name==='notes')renderNotes();
  if(name==='stats')renderStats();
  if(name==='missing')renderMissing();
  if(name==='profile'){renderProfile();loadAvatar();}
}

async function doLogout(){const fd=new FormData();fd.append('action','logout');await fetch('auth.php',{method:'POST',body:fd});window.location.href='index.php';}

// ── AVATAR ──
function avatarKey(){return'avatar_uid_<?= $_SESSION['user_id'] ?>';}
function loadAvatar(){
  const stored=localStorage.getItem(avatarKey());
  const img=document.getElementById('profileAvatarImg');
  const initials=document.getElementById('profileInitials');
  const delBtn=document.getElementById('avDelBtn');
  // sidebar avatar
  const sbAv=document.querySelector('.av');
  if(stored){
    img.src=stored;img.style.display='block';
    initials.style.display='none';
    delBtn.classList.add('visible');
    if(sbAv){sbAv.innerHTML=`<img src="${stored}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;}
  } else {
    img.src='';img.style.display='none';
    initials.style.display='';
    delBtn.classList.remove('visible');
    if(sbAv){sbAv.innerHTML='<?= $initials ?>';}
  }
}
function handleAvatarUpload(input){
  const file=input.files[0];if(!file)return;
  const reader=new FileReader();
  reader.onload=e=>{
    localStorage.setItem(avatarKey(),e.target.result);
    loadAvatar();
    updateEpPreview();
  };
  reader.readAsDataURL(file);
  input.value='';
}
function removeAvatar(){
  localStorage.removeItem(avatarKey());
  loadAvatar();
  updateEpPreview();
}

function newQuote(){const q=tx('quotes');document.getElementById('quoteText').textContent=q[Math.floor(Math.random()*q.length)];}

// ── INIT ──
setLang(lang);
renderTracker();
loadAvatar();
</script>
</body>
</html>