<?php
header("Content-Type: text/html; charset=UTF-8");

// ============================================================
// CONFIGURAZIONE FACILMENTE MODIFICABILE
// ============================================================
$siteConfig = [
    'name' => 'Marco Casaglia',
    'role' => 'Tecnico Informatico',
    'subtitle' => 'Supporto IT & Reti | Cybersecurity | Virtualizzazione | Cloud',
    'email' => 'casagliamarco@hotmail.it',
    'linkedin' => 'https://www.linkedin.com/in/marcocasaglia/',
    'github' => 'https://github.com/tuousername', // Aggiungi il tuo
    'cv_file' => 'Marco_Casaglia_CV.pdf',
    'photo' => 'immagine.JPG',
    'hero_title' => 'Infrastrutture IT che funzionano',
    'hero_subtitle' => 'Progetti concreti, soluzioni reali',
    'hero_description' => 'Specializzato in networking e virtualizzazione con Proxmox. Certificato Nethesis per soluzioni enterprise NethSecurity, NethServer e NethVoice.',
];

// STATISTICHE
$stats = [
    ['number' => '9+', 'label' => 'Progetti Completati'],
    ['number' => '18', 'label' => 'Certificazioni'],
    ['number' => '30+', 'label' => 'Tecnologie'],
    ['number' => '100%', 'label' => 'Commitment'],
];

// PROGETTI IN EVIDENZA (con immagini hero professionali)
$progetti = [
    [
        'title' => 'Homelab Proxmox VE - Self Hosting Completo',
        'desc' => 'Infrastruttura homelab con Proxmox VE per self-hosting di servizi. Virtualizzazione completa con VM dedicate, gestione risorse ottimizzata e ambiente di testing per nuove tecnologie.',
        'imgs' => ['progetti/proxmox-homelab.jpg'], // 1 immagine hero
        'tags' => ['Proxmox', 'Self-Hosting', 'Virtualizzazione', 'Homelab'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_homelab-proxmox-selfhosting-activity-7415758778748379136-sdP4',
        'featured' => true
    ],
    [
        'title' => 'Sistema Backup Integrato - Proxmox + TrueNAS',
        'desc' => 'Strategia di backup completa utilizzando Proxmox Backup Server integrato con TrueNAS. Backup automatici incrementali, snapshot ZFS e replica offsite per disaster recovery.',
        'imgs' => ['progetti/backup-system.jpg'],
        'tags' => ['Proxmox Backup', 'TrueNAS', 'Disaster Recovery', 'ZFS'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_proxmoxve-proxmoxbackup-truenas-activity-7367201924967780352-atvS',
        'featured' => true
    ],
    [
        'title' => 'Cablaggio Strutturato Homelab',
        'desc' => 'Progettazione e realizzazione cablaggio strutturato per homelab professionale. Patch panel, rack organizzato, etichettatura completa e gestione cavi secondo standard networking.',
        'imgs' => ['progetti/cablaggio.jpg'],
        'tags' => ['Networking', 'Cablaggio Strutturato', 'Patch Panel', 'Rack'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_networking-cablaggiostrutturato-homelab-activity-7383163155285352449-50Bh',
        'featured' => true
    ],
    [
        'title' => 'Assistenza PC - Riparazione Acer Extensa',
        'desc' => 'Intervento di assistenza hardware su laptop Acer Extensa: diagnostica guasti, sostituzione componenti difettosi, reinstallazione sistema operativo e recupero dati cliente.',
        'imgs' => ['progetti/assistenza-pc.jpg'],
        'tags' => ['Assistenza IT', 'Riparazione PC', 'Hardware', 'Troubleshooting'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_assistenzainformatica-riparazionepc-acerextensa-activity-7375525984214777856-_j1N',
        'featured' => false
    ],
    [
        'title' => 'Firewall IPFire - Network Security',
        'desc' => 'Implementazione firewall IPFire per protezione rete domestica. Configurazione IPS/IDS, VPN, content filtering e monitoring traffico real-time per massima sicurezza.',
        'imgs' => ['progetti/ipfire.jpg'],
        'tags' => ['IPFire', 'Firewall', 'IDS/IPS', 'Network Security'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_cybersecurity-networksecurity-ipfire-activity-7362830752981364736-ZQ_y',
        'featured' => false
    ],
    [
        'title' => 'Networking Stack - TrueNAS + MikroTik',
        'desc' => 'Configurazione avanzata networking con storage TrueNAS e router MikroTik. VLAN segregation, routing inter-VLAN, QoS e monitoring performance rete.',
        'imgs' => ['progetti/networking-stack.jpg'],
        'tags' => ['TrueNAS', 'MikroTik', 'Networking', 'VLAN'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_networking-truenas-mikrotik-activity-7341839205284651011-RNN-',
        'featured' => false
    ],
    [
        'title' => 'Veeam Backup Homelab',
        'desc' => 'Implementazione Veeam Backup per ambiente homelab. Backup automatici VM, replica verso storage esterno, retention policy personalizzate e test restore periodici.',
        'imgs' => ['progetti/veeam-backup.jpg'],
        'tags' => ['Veeam', 'Backup', 'VM Replication', 'Homelab'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_veeam-backup-homelab-activity-7328469701590728704-yR6L',
        'featured' => false
    ],
    [
        'title' => 'Progettazione Rete IT Professionale',
        'desc' => 'Design e implementazione architettura di rete completa: topologia fisica/logica, schema IP addressing, VLAN planning e documentazione tecnica dettagliata.',
        'imgs' => ['progetti/network-design.jpg'],
        'tags' => ['Network Design', 'Networking', 'IT Infrastructure', 'Documentation'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_networking-it-progettazionerete-activity-7304528755245379584-hR7B',
        'featured' => false
    ],
    [
        'title' => 'Upgrade SSD - Performance Tuning',
        'desc' => 'Upgrade hardware con installazione SSD per miglioramento performance: clonazione sistema operativo, migrazione dati, ottimizzazione BIOS e verifica incremento prestazioni.',
        'imgs' => ['progetti/upgrade-ssd.jpg'],
        'tags' => ['Upgrade', 'SSD', 'Performance', 'Hardware'],
        'link' => 'https://www.linkedin.com/posts/marcocasaglia_tech-upgrade-ssd-activity-7290432937894858753-lnuc',
        'featured' => false
    ],
];

$bio = "Diplomato in Sistemi Informativi Aziendali nel 2024. Mi occupo di progettazione e gestione di infrastrutture IT con particolare focus su virtualizzazione Proxmox e soluzioni open source. Certificato Nethesis (NethServer, NethSecurity, NethService, NethVoice) e ICDL IT-Security/Cybersecurity, con competenze su Linux e Windows Server. Nel mio lavoro quotidiano utilizzo software open source come OPNsense, Wazuh, Zabbix, Pulse, ZeroTier, Nextcloud, TrueNAS, AdGuard e CrowdSec per implementare soluzioni complete e affidabili. Ogni progetto è un'opportunità per applicare competenze tecniche solide e risolvere problemi concreti con strumenti moderni e sicuri.";

$competenze = [
    ['icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="9" height="9" rx="1"/><rect x="13" y="2" width="9" height="9" rx="1"/><rect x="2" y="13" width="9" height="9" rx="1"/><rect x="13" y="13" width="9" height="9" rx="1"/></svg>', 'title' => 'Virtualizzazione', 'desc' => 'Proxmox, VMware, ambienti virtuali HA, ottimizzazione risorse'],
    ['icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="6" width="22" height="12" rx="2"/><line x1="1" y1="10" x2="23" y2="10"/><circle cx="12" cy="14" r="2"/></svg>', 'title' => 'Networking', 'desc' => 'Configurazione LAN/WAN, firewall, VPN, switching'],
    ['icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>', 'title' => 'Cybersecurity', 'desc' => 'Hardening sistemi con Wazuh, ethical hacking, IDS/IPS'],
    ['icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M15 2v2M9 2v2M15 20v2M9 20v2M2 15h2M2 9h2M20 15h2M20 9h2"/></svg>', 'title' => 'Windows Server', 'desc' => 'Active Directory, GPO, gestione server e domini'],
    ['icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg>', 'title' => 'Cloud & Storage', 'desc' => 'NAS, backup Veeam/Acronis, cloud integration, disaster recovery'],
    ['icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M12 12h.01M17 12h.01M7 12h.01"/><path d="M12 2v4M12 18v4"/></svg>', 'title' => 'Monitoring & RMM', 'desc' => 'Zabbix monitoring, alerting, gestione remota infrastrutture'],
];

$attestati = [
    ["img"=>"certificati/Certificato_corso_NethSecurity_8.png","titolo"=>"NethSecurity8","ente"=>"Nethesis","data"=>"02 Dicembre 2025"],
    ["img"=>"certificati/Certificato_corso_NethSecurity_8_LAB.jpg","titolo"=>"Laboratorio NethSecurity8","ente"=>"Nethesis","data"=>"05 Febbraio 2026"],
    ["img"=>"certificati/Certificato_corso_NethServer_8.png","titolo"=>"NethServer8","ente"=>"Nethesis","data"=>"08 Dicembre 2025"],
    ["img"=>"certificati/Certificato_corso_NethService_8.png","titolo"=>"NethService8","ente"=>"Nethesis","data"=>"16 Dicembre 2025"],
    ["img"=>"certificati/Certificato_corso_NethVoice_8.png","titolo"=>"NethVoice8","ente"=>"Nethesis","data"=>"17 Dicembre 2025"],
    ["img"=>"certificati/ICDL_Certificato_IT-Security_Cyber_Security_1999580.jpeg","titolo"=>"ICDL IT-Security / Cyber Security","ente"=>"AICA","data"=>"16 Dicembre 2024"],
    ["img"=>"certificati/ICDL_Certificato ICDL Full Standard_1999580.jpeg","titolo"=>"ICDL Full Standard","ente"=>"AICA","data"=>"30 Gennaio 2025"],
    ["img"=>"certificati/Certificato ECDL EXPERT.jpg","titolo"=>"ECDL Expert","ente"=>"AICA","data"=>"28 Aprile 2016"],
    ["img"=>"certificati/UC-1ed0a912-109c-4fc6-a90b-94364473384b.jpg","titolo"=>"Proxmox per Comuni Mortali","ente"=>"Udemy","data"=>"26 Novembre 2025"],
    ["img"=>"certificati/attestatofrequenza_CSGMRC88T29E256X_119QPRTI2575294.jpeg","titolo"=>"Corso Inglese A1","ente"=>"Adecco","data"=>"02 Novembre 2025"],
    ["img"=>"certificati/UC-066d3437-70e2-4bb9-8c79-aafaadc98049.jpg","titolo"=>"Corso pratico Mikrotik","ente"=>"Udemy","data"=>"08 Settembre 2025"],
    ["img"=>"certificati/Sicurezza informatica & Cybersecurity per principianti.jpg","titolo"=>"Sicurezza Informatica & CyberSecurity per Principianti","ente"=>"Udemy","data"=>"15 Giugno 2023"],
    ["img"=>"certificati/UC-7819df63-8e4f-4ea1-a820-e2c9b692851a.jpg","titolo"=>"Digital Forensic; strumenti e metodologie","ente"=>"Udemy","data"=>"04 Dicembre 2025"],
    ["img"=>"certificati/UC-dc2bd4d6-0421-42fa-811f-99529e0ff6d3.jpeg","titolo"=>"Active Directory & Windows Server 2019","ente"=>"Udemy","data"=>"27 Dicembre 2024"],
    ["img"=>"certificati/Networking 101 corso di reti.jpeg","titolo"=>"Networking 101 - Corso di Reti","ente"=>"Udemy","data"=>"13 Settembre 2022"],
    ["img"=>"certificati/UC-c612262c-15a3-478a-8c50-6364944eb004.jpg","titolo"=>"Linux: dalle basi alla certificazione LPI - Exam 101","ente"=>"Udemy","data"=>"04 Giugno 2024"],
    ["img"=>"certificati/Sistemista_Informatico_Liv.1_Basi_di_Reti_e_Networking.jpg","titolo"=>"Sistemista Informatico Liv.1 - Basi di Reti e Networking","ente"=>"Udemy","data"=>"22 Marzo 2025"],
    ["img"=>"certificati/UC-4ca03a15-5ae7-4c90-8002-d2970e94a80b.jpg","titolo"=>"Linux Security per Aspiranti Ethical Hacker","ente"=>"Udemy","data"=>"28 Agosto 2024"],
];

$testimonials = [
    ["text"=>"Marco Casaglia is a quite exceptionally skilled professional with a proven track record of success in his field. With his strong work ethic, attention to detail, and innovative mindset, Marco consistently delivers outstanding results. His willing to learn and improve himself and the capability to adapt to diverse challenges and his excellent communication skills make him a valuable asset to any team. Marco's dedication to excellence and passion for his work make him a standout colleague and a pleasure to collaborate with.","name"=>"Enrico Vianello","role"=>"Director IT @ SolarEdge","img"=>"immagini/enrico.png"],
    ["text"=>"Good interaction during the team work and Good technical skills. It's a pleasure work with him.","name"=>"Simone Montagnoli","role"=>"Plant Manager @ Ramal","img"=>"immagini/simone.png"],
    ["text"=>"Operatore preciso e scrupoloso. Buon esercizio della leadership e concreta apertura verso il miglioramento continuo.","name"=>"Ing. Luca Livieri","role"=>"Operations Manager","img"=>"immagini/luca.png"],
    ["text"=>"Persona seria ed affidabile. Nello svolgimento delle sue collaborazioni, in alcune realtà aziendali multinazionali del territorio, ha sempre dimostrato proattività e disponibilità. La Curiosità lo porta a restare in constante aggiornamento, sia per accrescere le competenze acquisite sia per arricchire le sue passioni.","name"=>"Monia Barulli","role"=>"HR Recruiter @ Adecco","img"=>"immagini/monia.png"],
    ["text"=>"Persona valida, affidabile, precisa ed attenta; è stato un piacere collaborare con Marco.","name"=>"Andrea Coccetta","role"=>"HW Requirements, Test Engineer @ SolarEdge","img"=>"immagini/andrea.png"],
];
?>
<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?php echo $siteConfig['name']; ?> - Portfolio progetti IT, networking, virtualizzazione e cybersecurity">
<title><?php echo $siteConfig['name']; ?> - IT Infrastructure & Security Specialist</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#0a0e17;--bg2:#111827;--card:#1a2234;--card-h:#1f2a40;--acc:#c3f73a;--acc-d:rgba(195,247,58,.15);--acc-g:rgba(195,247,58,.3);--t1:#f0f2f5;--t2:#8892a4;--t3:#5a6478;--brd:rgba(255,255,255,.06);--brd-a:rgba(195,247,58,.2);--ff:'Outfit',sans-serif;--fm:'JetBrains Mono',monospace}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;scroll-padding-top:80px}
body{font-family:var(--ff);background:var(--bg);color:var(--t1);line-height:1.6;overflow-x:hidden}
::selection{background:var(--acc);color:var(--bg)}
img{max-width:100%;display:block}
a{color:var(--acc);text-decoration:none;transition:.3s}
a:hover{opacity:.85}
.ctn{max-width:1200px;margin:0 auto;padding:0 2rem}

/* Circuit BG */
.circuit-bg{position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.4;background-image:url("data:image/svg+xml,%3Csvg width='200' height='200' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3Cpattern id='c' x='0' y='0' width='200' height='200' patternUnits='userSpaceOnUse'%3E%3Cpath d='M40 0L40 40L0 40' fill='none' stroke='rgba(195,247,58,.06)' stroke-width='.5'/%3E%3Ccircle cx='40' cy='40' r='2' fill='rgba(195,247,58,.08)'/%3E%3Cpath d='M160 0L160 80L200 80' fill='none' stroke='rgba(195,247,58,.06)' stroke-width='.5'/%3E%3Ccircle cx='160' cy='80' r='1.5' fill='rgba(195,247,58,.08)'/%3E%3Cpath d='M100 100L100 160L60 160L60 200' fill='none' stroke='rgba(195,247,58,.06)' stroke-width='.5'/%3E%3Ccircle cx='100' cy='100' r='2' fill='rgba(195,247,58,.08)'/%3E%3Cpath d='M0 140L40 140L40 180' fill='none' stroke='rgba(195,247,58,.04)' stroke-width='.5'/%3E%3Cpath d='M180 140L180 200' fill='none' stroke='rgba(195,247,58,.04)' stroke-width='.5'/%3E%3Ccircle cx='180' cy='140' r='1.5' fill='rgba(195,247,58,.06)'/%3E%3C/pattern%3E%3C/defs%3E%3Crect width='100%25' height='100%25' fill='url(%23c)'/%3E%3C/svg%3E")}

/* NAV */
.navbar{position:fixed;top:0;left:0;right:0;z-index:1000;background:rgba(10,14,23,.85);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border-bottom:1px solid var(--brd);transition:.3s}
.navbar.scrolled{background:rgba(10,14,23,.95);box-shadow:0 4px 30px rgba(0,0,0,.3)}
.nav-in{display:flex;justify-content:space-between;align-items:center;padding:1rem 2rem;max-width:1200px;margin:0 auto}
.nav-logo{display:flex;align-items:center;gap:.75rem}
.nav-logo-i{width:36px;height:36px;background:var(--acc);border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:var(--fm);font-weight:700;font-size:1rem;color:var(--bg)}
.nav-logo-t{font-weight:700;font-size:1.1rem;color:var(--t1)}
.nav-logo-t span{color:var(--acc)}
.nav-ul{display:flex;list-style:none;gap:.25rem}
.nav-ul a{color:var(--t2);font-size:.9rem;font-weight:500;padding:.5rem 1rem;border-radius:8px;transition:.3s}
.nav-ul a:hover,.nav-ul a.active{color:var(--acc);background:var(--acc-d)}
.nav-cta{background:var(--acc)!important;color:var(--bg)!important;font-weight:600!important;padding:.5rem 1.25rem!important;border-radius:8px!important}
.nav-cta:hover{opacity:.9!important;box-shadow:0 0 20px var(--acc-g)}
.hamburger{display:none;flex-direction:column;cursor:pointer;gap:5px;z-index:1001}
.hamburger span{width:25px;height:2px;background:var(--t1);transition:.3s;border-radius:2px}
.hamburger.active span:nth-child(1){transform:rotate(45deg) translate(5px,5px)}
.hamburger.active span:nth-child(2){opacity:0}
.hamburger.active span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}

/* HERO RINNOVATA */
.hero{position:relative;min-height:100vh;display:flex;align-items:center;padding-top:80px;overflow:hidden}
.hero::before{content:'';position:absolute;top:-50%;right:-20%;width:800px;height:800px;background:radial-gradient(circle,var(--acc-g) 0%,transparent 70%);opacity:.15;pointer-events:none}
.hero-content{text-align:center;max-width:900px;margin:0 auto;position:relative;z-index:1;animation:fadeUp .8s ease-out}
.hero-badge{display:inline-flex;align-items:center;gap:.5rem;font-family:var(--fm);font-size:.85rem;color:var(--acc);background:var(--acc-d);padding:.5rem 1.25rem;border-radius:50px;border:1px solid var(--brd-a);margin-bottom:2rem}
.hero-badge::before{content:'●';font-size:.6rem;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}
.hero h1{font-size:clamp(2.5rem,6vw,4.5rem);font-weight:900;line-height:1.1;margin-bottom:1.5rem;background:linear-gradient(135deg,var(--t1) 0%,var(--acc) 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.hero-sub{font-size:clamp(1.1rem,2vw,1.5rem);color:var(--t2);margin-bottom:1rem;font-weight:400}
.hero-desc{font-size:1.1rem;color:var(--t3);line-height:1.8;margin-bottom:3rem;max-width:700px;margin-left:auto;margin-right:auto}
.hero-btns{display:flex;gap:1.25rem;justify-content:center;flex-wrap:wrap;margin-bottom:4rem}
.btn-p{display:inline-flex;align-items:center;gap:.6rem;background:var(--acc);color:var(--bg);font-weight:700;padding:1rem 2.25rem;border-radius:12px;font-size:1rem;transition:.3s;border:none;cursor:pointer;font-family:var(--ff)}
.btn-p:hover{box-shadow:0 0 30px var(--acc-g);transform:translateY(-3px);color:var(--bg)}
.btn-s{display:inline-flex;align-items:center;gap:.6rem;background:transparent;color:var(--t1);font-weight:600;padding:1rem 2.25rem;border-radius:12px;font-size:1rem;border:1px solid var(--brd);transition:.3s}
.btn-s:hover{border-color:var(--acc);color:var(--acc);background:var(--acc-d)}

/* STATS */
.hero-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;max-width:900px;margin:0 auto}
.stat-item{text-align:center;padding:1.5rem;background:var(--card);border:1px solid var(--brd);border-radius:12px;transition:.3s}
.stat-item:hover{border-color:var(--brd-a);transform:translateY(-4px)}
.stat-num{font-size:2.5rem;font-weight:900;color:var(--acc);font-family:var(--fm);display:block;margin-bottom:.25rem}
.stat-label{font-size:.9rem;color:var(--t3);font-weight:500}

/* SECTIONS */
.sec{position:relative;z-index:1;padding:6rem 0}
.sec-label{font-family:var(--fm);font-size:.85rem;color:var(--acc);text-transform:uppercase;letter-spacing:2px;margin-bottom:.75rem}
.sec-label::before{content:'// ';opacity:.5}
.sec-title{font-size:clamp(1.8rem,3.5vw,2.5rem);font-weight:800;margin-bottom:1rem;line-height:1.2}
.sec-div{width:60px;height:3px;background:var(--acc);border-radius:3px;margin-bottom:3rem}

/* PROGETTI - SEZIONE PRINCIPALE */
.proj-head{text-align:center;margin-bottom:4rem}
.proj-tabs{display:flex;justify-content:center;gap:1rem;margin-bottom:3rem}
.proj-tab{padding:.75rem 2rem;background:var(--card);border:1px solid var(--brd);border-radius:10px;color:var(--t2);font-weight:600;font-size:.9rem;cursor:pointer;transition:.3s}
.proj-tab:hover,.proj-tab.active{background:var(--acc-d);border-color:var(--brd-a);color:var(--acc)}

.proj-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:2rem}
.proj-card{background:var(--card);border:1px solid var(--brd);border-radius:16px;overflow:hidden;transition:.4s;cursor:pointer;position:relative}
.proj-card.featured{grid-column:span 1}
.proj-card:hover{border-color:var(--brd-a);transform:translateY(-6px);box-shadow:0 20px 60px rgba(0,0,0,.4)}

.proj-img{position:relative;width:100%;padding-top:56%;overflow:hidden;background:linear-gradient(135deg,var(--bg2),var(--card))}
.proj-img img{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;transition:.4s}
.proj-card:hover .proj-img img{transform:scale(1.08)}
.proj-badge{position:absolute;top:1rem;right:1rem;background:var(--acc);color:var(--bg);padding:.35rem .9rem;border-radius:20px;font-size:.75rem;font-weight:700;font-family:var(--fm);z-index:2}

.proj-content{padding:1.75rem}
.proj-content h3{font-size:1.25rem;font-weight:700;margin-bottom:.75rem;line-height:1.3}
.proj-content p{color:var(--t2);font-size:.95rem;line-height:1.7;margin-bottom:1.25rem}
.proj-tags{display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1rem}
.proj-tag{font-family:var(--fm);font-size:.75rem;background:var(--acc-d);color:var(--acc);padding:.35rem .8rem;border-radius:6px;border:1px solid var(--brd-a)}
.proj-link{display:inline-flex;align-items:center;gap:.5rem;color:var(--acc);font-weight:600;font-size:.9rem;transition:.3s}
.proj-link:hover{gap:.8rem}
.proj-link svg{width:16px;height:16px}

/* PROJECT IMAGE GRID - Professional Layout */
.proj-img-grid{position:relative;width:100%;height:0;padding-top:56.25%;overflow:hidden;background:var(--bg2);border-radius:12px 12px 0 0}
.proj-img-grid img{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;transition:.5s ease}

/* Hover Effect */
.proj-card:hover .proj-img-grid img{transform:scale(1.08);filter:brightness(1.1)}

/* Overlay gradient per leggibilità badge */
.proj-img-grid::after{content:'';position:absolute;inset:0;background:linear-gradient(to bottom,rgba(10,14,23,0) 60%,rgba(10,14,23,.4) 100%);pointer-events:none;z-index:1}

/* Badge positioning */
.proj-badge{z-index:2}

/* SKILLS */
.sk-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
.sk-card{background:var(--card);border:1px solid var(--brd);border-radius:16px;padding:2rem;transition:.4s;position:relative;overflow:hidden}
.sk-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--acc);transform:scaleX(0);transform-origin:left;transition:.4s}
.sk-card:hover{border-color:var(--brd-a);background:var(--card-h);transform:translateY(-4px);box-shadow:0 12px 40px rgba(0,0,0,.3)}
.sk-card:hover::before{transform:scaleX(1)}
.sk-icon{width:48px;height:48px;color:var(--acc);margin-bottom:1.25rem}
.sk-card h3{font-size:1.15rem;font-weight:700;margin-bottom:.5rem}
.sk-card p{color:var(--t2);font-size:.9rem;line-height:1.5}

/* ABOUT */
.ab-grid{display:grid;grid-template-columns:2fr 1fr;gap:4rem;align-items:center}
.ab-text{font-size:1.05rem;color:var(--t2);line-height:1.8;text-align:justify}
.ab-photo{position:relative;width:300px;height:300px;margin:0 auto}
.ab-photo::before{content:'';position:absolute;inset:-3px;border-radius:50%;background:conic-gradient(var(--acc),transparent 30%,var(--acc) 60%,transparent 80%,var(--acc));animation:spin 8s linear infinite}
.ab-photo::after{content:'';position:absolute;inset:3px;border-radius:50%;background:var(--bg)}
.ab-photo img{position:relative;z-index:1;width:100%;height:100%;object-fit:cover;border-radius:50%;border:4px solid var(--bg)}

/* CERTS */
.ct-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem}
.ct-card{background:var(--card);border:1px solid var(--brd);border-radius:16px;overflow:hidden;transition:.4s;cursor:pointer}
.ct-card:hover{border-color:var(--brd-a);transform:translateY(-4px);box-shadow:0 12px 40px rgba(0,0,0,.3)}
.ct-img{position:relative;width:100%;padding-top:70%;overflow:hidden;background:var(--bg2)}
.ct-img img{position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;transition:.4s}
.ct-card:hover .ct-img img{transform:scale(1.05)}
.ct-ov{position:absolute;inset:0;background:rgba(10,14,23,.5);display:flex;align-items:center;justify-content:center;opacity:0;transition:.3s}
.ct-card:hover .ct-ov{opacity:1}
.ct-ov-i{width:50px;height:50px;background:var(--acc);border-radius:50%;display:flex;align-items:center;justify-content:center}
.ct-ov-i svg{width:24px;height:24px;color:var(--bg)}
.ct-info{padding:1.25rem}
.ct-info h3{font-size:.95rem;font-weight:600;margin-bottom:.5rem;line-height:1.3}
.ct-meta{display:flex;justify-content:space-between;align-items:center;font-size:.8rem;color:var(--t3)}
.ct-badge{font-family:var(--fm);font-size:.75rem;background:var(--acc-d);color:var(--acc);padding:.2rem .6rem;border-radius:20px}

/* LIGHTBOX */
.lb{display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,.92);backdrop-filter:blur(10px);align-items:center;justify-content:center;padding:2rem;cursor:zoom-out}
.lb.active{display:flex}
.lb img{max-width:90%;max-height:90vh;border-radius:12px;box-shadow:0 20px 60px rgba(0,0,0,.5)}
.lb-close{position:absolute;top:2rem;right:2rem;width:44px;height:44px;background:var(--card);border:1px solid var(--brd);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--t1);font-size:1.2rem;transition:.3s}
.lb-close:hover{background:var(--acc);color:var(--bg)}

/* TESTIMONIALS */
.tm-sec{background:var(--bg2);border-top:1px solid var(--brd);border-bottom:1px solid var(--brd)}
.tm-car{position:relative;max-width:700px;margin:0 auto}
.tm-slide{display:none;animation:fadeIn .6s ease}
.tm-slide.active{display:block}
.tm-content{background:var(--card);border:1px solid var(--brd);border-radius:16px;padding:2.5rem}
.tm-q{font-size:3rem;color:var(--acc);opacity:.3;font-family:Georgia,serif;line-height:1;margin-bottom:.5rem}
.tm-content p{font-size:1.05rem;color:var(--t2);line-height:1.7;font-style:italic}
.tm-author{display:flex;align-items:center;gap:1rem;margin-top:1.5rem;padding-top:1.5rem;border-top:1px solid var(--brd)}
.tm-author img{width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid var(--acc-d)}
.tm-name{font-weight:700;font-size:.95rem}
.tm-role{font-size:.85rem;color:var(--t3)}
.tm-dots{display:flex;justify-content:center;gap:.5rem;margin-top:2rem}
.tm-dot{width:10px;height:10px;border-radius:50%;background:var(--t3);cursor:pointer;transition:.3s;border:none}
.tm-dot.active{background:var(--acc);box-shadow:0 0 10px var(--acc-g)}

/* CONTACT */
.co-grid{display:grid;grid-template-columns:1fr 1fr;gap:3rem;align-items:center}
.co-cards{display:flex;flex-direction:column;gap:1rem}
.co-card{background:var(--card);border:1px solid var(--brd);border-radius:14px;padding:1.5rem 2rem;display:flex;align-items:center;gap:1.25rem;transition:.3s}
.co-card:hover{border-color:var(--brd-a);background:var(--card-h);transform:translateX(8px)}
.co-icon{width:50px;height:50px;min-width:50px;background:var(--acc-d);border-radius:12px;display:flex;align-items:center;justify-content:center}
.co-icon svg{width:24px;height:24px;color:var(--acc)}
.co-card h4{font-size:.85rem;color:var(--t3);font-weight:400;margin-bottom:.2rem}
.co-card p,.co-card a{font-size:1rem;font-weight:600}
.co-cta{text-align:center}
.co-cta h3{font-size:1.8rem;font-weight:800;margin-bottom:1rem}
.co-cta h3 span{color:var(--acc)}
.co-cta p{color:var(--t2);margin-bottom:2rem;font-size:1.05rem}

/* FOOTER */
footer{position:relative;z-index:1;background:var(--bg2);border-top:1px solid var(--brd);padding:2rem 0;text-align:center}
.ft-text{color:var(--t3);font-size:.85rem}
.ft-text span{color:var(--acc)}
.scroll-top{position:fixed;bottom:2rem;right:2rem;z-index:999;width:44px;height:44px;background:var(--acc);color:var(--bg);border:none;border-radius:12px;display:flex;align-items:center;justify-content:center;cursor:pointer;opacity:0;pointer-events:none;transition:.3s;box-shadow:0 4px 20px var(--acc-g)}
.scroll-top.visible{opacity:1;pointer-events:all}
.scroll-top:hover{transform:translateY(-3px)}

/* ANIMS */
@keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.reveal{opacity:0;transform:translateY(30px);transition:.7s}
.reveal.visible{opacity:1;transform:translateY(0)}

/* RESPONSIVE */
@media(max-width:1024px){
.sk-grid,.ct-grid{grid-template-columns:repeat(2,1fr)}
.proj-grid{grid-template-columns:1fr}
.proj-card.featured{grid-column:span 1}
.hero-stats{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:768px){
.nav-ul{display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(10,14,23,.98);flex-direction:column;align-items:center;justify-content:center;gap:1rem}
.nav-ul.open{display:flex}
.nav-ul a{font-size:1.3rem;padding:.75rem 2rem}
.hamburger{display:flex}
.sk-grid,.ct-grid,.proj-grid{grid-template-columns:1fr}
.ab-grid,.co-grid{grid-template-columns:1fr;gap:2rem}
.ab-grid{grid-template-columns:1fr}
.ab-photo{order:-1}
.sec{padding:4rem 0}
.ctn{padding:0 1.25rem}
.hero-stats{grid-template-columns:repeat(2,1fr);gap:1rem}
.proj-tabs{flex-wrap:wrap}
}
</style>
</head>
<body>
<div class="circuit-bg"></div>

<!-- NAV -->
<nav class="navbar" id="navbar">
<div class="nav-in">
<a href="#home" class="nav-logo"><div class="nav-logo-i">MC</div><div class="nav-logo-t">Marco Casaglia<span></span></div></a>
<ul class="nav-ul" id="navLinks">
<li><a href="#home">Home</a></li>
<li><a href="#progetti">Progetti</a></li>
<li><a href="#competenze">Competenze</a></li>
<li><a href="#chi-sono">Chi Sono</a></li>
<li><a href="#certificazioni">Certificazioni</a></li>
<li><a href="#referenze">Referenze</a></li>
<li><a href="#contatti" class="nav-cta">Contatti</a></li>
</ul>
<div class="hamburger" id="hamburger" onclick="toggleMenu()"><span></span><span></span><span></span></div>
</div>
</nav>

<!-- HERO RINNOVATA -->
<section class="hero sec" id="home">
<div class="ctn">
<div class="hero-content">
<div class="hero-badge">
<span>Tecnico Informatico Certificato</span>
</div>
<h1><?=$siteConfig['hero_title']?></h1>
<p class="hero-sub"><?=$siteConfig['hero_subtitle']?></p>
<p class="hero-desc"><?=$siteConfig['hero_description']?></p>
<div class="hero-btns">
<a href="#progetti" class="btn-p">
<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
Vedi i Progetti
</a>
<a href="#contatti" class="btn-s">
<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
Parliamone
</a>
</div>
<div class="hero-stats">
<?php foreach($stats as $i=>$st):?>
<div class="stat-item reveal" style="transition-delay:<?=$i*0.1?>s">
<span class="stat-num"><?=$st['number']?></span>
<span class="stat-label"><?=$st['label']?></span>
</div>
<?php endforeach;?>
</div>
</div>
</div>
</section>

<!-- PROGETTI - SEZIONE PRINCIPALE -->
<section class="sec" id="progetti" style="background:var(--bg2);border-top:1px solid var(--brd);border-bottom:1px solid var(--brd)">
<div class="ctn">
<div class="proj-head reveal">
<div class="sec-label">Portfolio</div>
<h2 class="sec-title">Progetti in Evidenza</h2>
<div class="sec-div" style="margin:0 auto"></div>
<p style="color:var(--t2);max-width:700px;margin:0 auto;font-size:1.05rem">
Infrastrutture reali che ho progettato, implementato e mantenuto. Ogni progetto risolve problemi concreti con soluzioni tecnologiche moderne.
</p>
</div>

<div class="proj-tabs reveal">
<button class="proj-tab active" onclick="filterProjects('all')">Tutti</button>
<button class="proj-tab" onclick="filterProjects('featured')">In Evidenza</button>
<button class="proj-tab" onclick="filterProjects('infra')">Infrastruttura</button>
<button class="proj-tab" onclick="filterProjects('network')">Networking</button>
</div>

<div class="proj-grid">
<?php foreach($progetti as $i=>$p):?>
<div class="proj-card reveal <?=$p['featured']?'featured':''?>" style="transition-delay:<?=($i%2)*0.1?>s" data-featured="<?=$p['featured']?'true':'false'?>" data-category="<?=stripos($p['title'],'firewall')!==false||stripos($p['title'],'security')!==false?'security':(stripos($p['title'],'network')!==false||stripos($p['title'],'cablaggio')!==false||stripos($p['title'],'mikrotik')!==false?'network':'infra')?>">
<div class="proj-img-grid">
<?php if($p['featured']):?>
<span class="proj-badge">FEATURED</span>
<?php endif;?>
<img src="<?=$p['imgs'][0]?>" alt="<?=htmlspecialchars($p['title'])?>" loading="lazy">
</div>
<div class="proj-content">
<h3><?=$p['title']?></h3>
<p><?=$p['desc']?></p>
<div class="proj-tags">
<?php foreach($p['tags'] as $tag):?>
<span class="proj-tag"><?=$tag?></span>
<?php endforeach;?>
</div>
<?php if($p['link'] !== '#'):?>
<a href="<?=$p['link']?>" target="_blank" class="proj-link">
Vedi dettagli
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
</a>
<?php endif;?>
</div>
</div>
<?php endforeach;?>
</div>

<div style="text-align:center;margin-top:3rem" class="reveal">
<a href="https://www.linkedin.com/in/marcocasaglia/recent-activity/all/" target="_blank" class="btn-s" style="display:inline-flex">
<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
Vedi tutti i progetti su LinkedIn
</a>
</div>
</div>
</section>

<!-- COMPETENZE -->
<section class="sec" id="competenze">
<div class="ctn">
<div class="reveal"><div class="sec-label">Stack Tecnologico</div><h2 class="sec-title">Competenze Tecniche</h2><div class="sec-div"></div></div>
<div class="sk-grid">
<?php foreach($competenze as $i=>$s):?>
<div class="sk-card reveal" style="transition-delay:<?=$i*0.1?>s"><div class="sk-icon"><?=$s['icon']?></div><h3><?=$s['title']?></h3><p><?=$s['desc']?></p></div>
<?php endforeach;?>
</div>
</div>
</section>

<!-- NETHESIS CERTIFIED PARTNER -->
<section class="sec" style="padding:4rem 0;background:var(--bg2);border-top:1px solid var(--brd);border-bottom:1px solid var(--brd)">
<div class="ctn">
<div class="reveal" style="text-align:center">
<div class="sec-label" style="text-align:center">Partnership Ufficiale</div>
<h2 class="sec-title" style="text-align:center">Nethesis Certified Partner</h2>
<div class="sec-div" style="margin:0 auto 2.5rem"></div>
<div style="max-width:450px;margin:0 auto 2rem;background:white;padding:3rem 2rem;border-radius:20px;box-shadow:0 15px 50px rgba(0,0,0,.4);border:1px solid var(--brd-a)">
<img src="logo_nethesis_certified-partner.jpg" alt="Nethesis Certified Partner" style="width:100%;height:auto;display:block">
</div>
<p style="color:var(--t2);max-width:750px;margin:0 auto;font-size:1.1rem;line-height:1.8">
Certificato Nethesis per progettazione, implementazione e gestione soluzioni enterprise <strong style="color:var(--t1)">NethSecurity</strong>, <strong style="color:var(--t1)">NethServer</strong>, <strong style="color:var(--t1)">NethService</strong> e <strong style="color:var(--t1)">NethVoice</strong>.
</p>
</div>
</div>
</section>

<!-- CHI SONO -->
<section class="sec" id="chi-sono" style="background:var(--bg2);border-top:1px solid var(--brd);border-bottom:1px solid var(--brd)">
<div class="ctn">
<div class="reveal"><div class="sec-label">Background</div><h2 class="sec-title">Chi sono</h2><div class="sec-div"></div></div>
<div class="ab-grid">
<div class="ab-text reveal">
<p style="margin-bottom:1.5rem"><?=$bio?></p>
<p style="margin-bottom:1.5rem">I miei progetti nascono dall'esigenza di risolvere problemi reali: automatizzare task ripetitivi, proteggere infrastrutture, ottimizzare performance. Ogni implementazione è documentata, testata e pronta per ambienti di produzione.</p>
<p>Nel tempo libero approfondisco nuove tecnologie attraverso laboratori pratici, testing di soluzioni innovative e studio di documentazione tecnica.</p>
</div>
<div class="ab-photo reveal" style="transition-delay:.2s">
<img src="<?=$siteConfig['photo']?>" alt="<?=$siteConfig['name']?>">
</div>
</div>
</div>
</section>

<!-- CERTIFICAZIONI -->
<section class="sec" id="certificazioni">
<div class="ctn">
<div class="reveal"><div class="sec-label">Certificazioni</div><h2 class="sec-title">Certificazioni Professionali</h2><div class="sec-div"></div></div>
<div class="ct-grid">
<?php foreach($attestati as $i=>$c):?>
<div class="ct-card reveal" style="transition-delay:<?=($i%3)*0.1?>s" onclick="openLB('<?=htmlspecialchars($c['img'])?>')">
<div class="ct-img">
<img src="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-src="<?=htmlspecialchars($c['img'])?>" alt="<?=htmlspecialchars($c['titolo'])?>" class="lazy" loading="lazy">
<div class="ct-ov"><div class="ct-ov-i"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/><path d="M11 8v6M8 11h6"/></svg></div></div>
</div>
<div class="ct-info"><h3><?=$c['titolo']?></h3><div class="ct-meta"><span><?=$c['data']?></span><span class="ct-badge"><?=$c['ente']?></span></div></div>
</div>
<?php endforeach;?>
</div>
</div>
</section>

<!-- LIGHTBOX -->
<div class="lb" id="lb" onclick="closeLB()"><button class="lb-close" onclick="closeLB()">&times;</button><img src="" alt="Certificato" id="lb-img"></div>

<!-- REFERENZE -->
<section class="sec tm-sec" id="referenze" style="background:var(--bg2)">
<div class="ctn">
<div class="reveal" style="text-align:center"><div class="sec-label" style="text-align:center">Referenze</div><h2 class="sec-title" style="text-align:center">Collaborazioni Passate</h2><div class="sec-div" style="margin:0 auto 3rem"></div></div>
<div class="tm-car reveal">
<?php foreach($testimonials as $i=>$t):?>
<div class="tm-slide <?=$i===0?'active':''?>">
<div class="tm-content">
<div class="tm-q">&ldquo;</div>
<p><?=$t['text']?></p>
<div class="tm-author">
<img src="<?=$t['img']?>" alt="<?=$t['name']?>" loading="lazy">
<div><div class="tm-name"><?=$t['name']?></div><div class="tm-role"><?=$t['role']?></div></div>
</div>
</div>
</div>
<?php endforeach;?>
<div class="tm-dots">
<?php foreach($testimonials as $i=>$t):?>
<button class="tm-dot <?=$i===0?'active':''?>" onclick="goSlide(<?=$i?>)"></button>
<?php endforeach;?>
</div>
</div>
</div>
</section>

<!-- CONTATTI -->
<section class="sec" id="contatti">
<div class="ctn">
<div class="co-grid">
<div class="reveal">
<div class="sec-label">Contatti</div><h2 class="sec-title">Scrivimi</h2><div class="sec-div"></div>
<p style="color:var(--t2);margin-bottom:2rem;font-size:1.05rem">Per informazioni, collaborazioni o supporto tecnico, contattami via email o LinkedIn.</p>
<div class="co-cards">
<a href="mailto:<?=$siteConfig['email']?>" class="co-card">
<div class="co-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
<div><h4>Email</h4><p><?=$siteConfig['email']?></p></div>
</a>
<a href="<?=$siteConfig['linkedin']?>" target="_blank" class="co-card">
<div class="co-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></div>
<div><h4>LinkedIn</h4><p>linkedin.com/in/marcocasaglia</p></div>
</a>
<a href="https://github.com/rustdesk/rustdesk/releases/download/1.4.5/rustdesk-1.4.5-x86_64.exe" target="_blank" download class="co-card" style="background:linear-gradient(135deg,var(--acc-d),var(--card));border-color:var(--brd-a)">
<div class="co-icon" style="background:var(--acc)"><svg viewBox="0 0 24 24" fill="none" stroke="var(--bg)" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/><path d="M8 7h8M8 11h8"/></svg></div>
<div style="display:flex;align-items:center;gap:.5rem">
<div style="flex:1"><h4>Assistenza Remota</h4><p style="color:var(--acc);font-weight:700;display:flex;align-items:center;gap:.4rem"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg> Scarica RustDesk</p></div>
</div>
</a>
</div>
</div>
<div class="co-cta reveal" style="transition-delay:.2s">
<h3>Curriculum <span>Completo</span></h3>
<p>Vuoi conoscere nel dettaglio il mio background? Scarica il CV in formato PDF.</p>
<a href="<?=$siteConfig['cv_file']?>?v=<?=time()?>" class="btn-p" target="_blank" style="font-size:1.1rem;padding:1rem 2.5rem">
<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
Scarica CV
</a>
</div>
</div>
</div>
</section>

<!-- FOOTER -->
<footer>
<div class="ctn"><p class="ft-text">&copy; <?=date('Y')?> <span><?=$siteConfig['name']?></span>. Tutti i diritti riservati. | <a href="privacy-policy.html" style="color:var(--acc);text-decoration:none">Privacy Policy</a></p></div>
</footer>

<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
</button>

<script>
const nb=document.getElementById('navbar'),st=document.getElementById('scrollTop');
window.addEventListener('scroll',()=>{
nb.classList.toggle('scrolled',scrollY>50);
st.classList.toggle('visible',scrollY>400);
const secs=document.querySelectorAll('section[id]');let cur='';
secs.forEach(s=>{if(scrollY>=s.offsetTop-150)cur=s.id});
document.querySelectorAll('.nav-ul a').forEach(a=>{a.classList.toggle('active',a.getAttribute('href')==='#'+cur)});
});

function toggleMenu(){document.getElementById('navLinks').classList.toggle('open');document.getElementById('hamburger').classList.toggle('active')}
document.querySelectorAll('.nav-ul a').forEach(a=>a.addEventListener('click',()=>{document.getElementById('navLinks').classList.remove('open');document.getElementById('hamburger').classList.remove('active')}));

// Lazy loading
const lo=new IntersectionObserver(e=>e.forEach(en=>{if(en.isIntersecting){const i=en.target;i.src=i.dataset.src;i.classList.remove('lazy');lo.unobserve(i)}}),{rootMargin:'200px'});
document.querySelectorAll('.lazy').forEach(i=>lo.observe(i));

// Reveal
const ro=new IntersectionObserver(e=>e.forEach(en=>{if(en.isIntersecting){en.target.classList.add('visible');ro.unobserve(en.target)}}),{threshold:.1,rootMargin:'0px 0px -50px 0px'});
document.querySelectorAll('.reveal').forEach(el=>ro.observe(el));

// Lightbox
function openLB(s){const l=document.getElementById('lb');document.getElementById('lb-img').src=s;l.classList.add('active');document.body.style.overflow='hidden'}
function closeLB(){document.getElementById('lb').classList.remove('active');document.body.style.overflow=''}
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeLB()});

// Testimonials
let cs=0;const sl=document.querySelectorAll('.tm-slide'),dt=document.querySelectorAll('.tm-dot');let ai;
function goSlide(n){sl[cs].classList.remove('active');dt[cs].classList.remove('active');cs=n;sl[cs].classList.add('active');dt[cs].classList.add('active');clearInterval(ai);ai=setInterval(()=>goSlide((cs+1)%sl.length),6000)}
if(sl.length>0)ai=setInterval(()=>goSlide((cs+1)%sl.length),6000);

// Projects Filter
function filterProjects(cat){
document.querySelectorAll('.proj-tab').forEach(t=>t.classList.remove('active'));
event.target.classList.add('active');
const cards=document.querySelectorAll('.proj-card');
cards.forEach(c=>{
if(cat==='all'){
c.style.display='block';
}else if(cat==='featured'){
c.style.display=c.dataset.featured==='true'?'block':'none';
}else{
c.style.display=c.dataset.category===cat?'block':'none';
}
});
}
</script>
</body>
</html>