<?php
if (!defined('ABSPATH')) {
    exit;
}

function pw_service_art($key, $suffix = '')
{
    $arts = array(
        'webdesign' => '<rect x="40" y="60" width="360" height="270" rx="20" fill="none" stroke="url(#pw-sa-webdesign)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><line x1="40" y1="100" x2="400" y2="100" fill="none" stroke="url(#pw-sa-webdesign)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></line><circle cx="66" cy="80" r="5" fill="url(#pw-sa-webdesign)" fill-opacity="1"></circle><circle cx="86" cy="80" r="5" fill="url(#pw-sa-webdesign)" fill-opacity="0.7"></circle><circle cx="106" cy="80" r="5" fill="url(#pw-sa-webdesign)" fill-opacity="0.45"></circle><rect x="70" y="128" width="170" height="20" rx="6" fill="url(#pw-sa-webdesign)" fill-opacity="0.9"></rect><rect x="70" y="160" width="130" height="10" rx="5" fill="url(#pw-sa-webdesign)" fill-opacity="0.4"></rect><rect x="70" y="180" width="150" height="10" rx="5" fill="url(#pw-sa-webdesign)" fill-opacity="0.4"></rect><rect x="270" y="124" width="100" height="80" rx="12" fill="url(#pw-sa-webdesign)" fill-opacity="0.25" stroke="url(#pw-sa-webdesign)" stroke-width="3"></rect><rect x="70" y="228" width="90" height="72" rx="12" fill="none" stroke="url(#pw-sa-webdesign)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><rect x="175" y="228" width="90" height="72" rx="12" fill="none" stroke="url(#pw-sa-webdesign)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><rect x="280" y="228" width="90" height="72" rx="12" fill="none" stroke="url(#pw-sa-webdesign)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><path d="M330 290 L330 350 L344 336 L356 362 L366 357 L354 331 L374 331 Z" fill="#f6eee3" stroke="#0c0806" stroke-width="3" stroke-linejoin="round"></path><circle cx="70" cy="390" r="14" fill="url(#pw-sa-webdesign)" fill-opacity="1"></circle><circle cx="110" cy="390" r="14" fill="url(#pw-sa-webdesign)" fill-opacity="0.6"></circle><circle cx="150" cy="390" r="14" fill="url(#pw-sa-webdesign)" fill-opacity="0.3"></circle>',
        'apps' => '<rect x="150" y="30" width="140" height="290" rx="30" fill="none" stroke="url(#pw-sa-apps)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><line x1="200" y1="52" x2="240" y2="52" fill="none" stroke="url(#pw-sa-apps)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></line><rect x="168" y="74" width="104" height="60" rx="12" fill="url(#pw-sa-apps)" fill-opacity="0.85"></rect><rect x="168" y="148" width="104" height="26" rx="8" fill="url(#pw-sa-apps)" fill-opacity="0.3"></rect><rect x="168" y="184" width="104" height="26" rx="8" fill="url(#pw-sa-apps)" fill-opacity="0.3"></rect><rect x="168" y="220" width="104" height="26" rx="8" fill="url(#pw-sa-apps)" fill-opacity="0.3"></rect><circle cx="220" cy="292" r="10" fill="none" stroke="url(#pw-sa-apps)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></circle><rect x="20" y="150" width="120" height="74" rx="16" fill="#1a120b" stroke="url(#pw-sa-apps)" stroke-width="3"></rect><circle cx="48" cy="187" r="14" fill="url(#pw-sa-apps)" fill-opacity="0.9"></circle><rect x="70" y="176" width="56" height="8" rx="4" fill="url(#pw-sa-apps)" fill-opacity="0.6"></rect><rect x="70" y="192" width="40" height="8" rx="4" fill="url(#pw-sa-apps)" fill-opacity="0.35"></rect><rect x="300" y="200" width="124" height="96" rx="16" fill="#1a120b" stroke="url(#pw-sa-apps)" stroke-width="3"></rect><rect x="318" y="256" width="14" height="24" rx="3" fill="url(#pw-sa-apps)" fill-opacity="0.5"></rect><rect x="340" y="240" width="14" height="40" rx="3" fill="url(#pw-sa-apps)" fill-opacity="0.7"></rect><rect x="362" y="226" width="14" height="54" rx="3" fill="url(#pw-sa-apps)" fill-opacity="0.9"></rect><rect x="384" y="214" width="14" height="66" rx="3" fill="url(#pw-sa-apps)" fill-opacity="1"></rect><path d="M150 380 h140" fill="none" stroke="url(#pw-sa-apps)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><path d="M180 400 h80" fill="none" stroke="url(#pw-sa-apps)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>',
        'ai' => '<rect x="50" y="40" width="340" height="200" rx="18" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><path d="M150 100 L160 128 L188 138 L160 148 L150 176 L140 148 L112 138 L140 128 Z" fill="url(#pw-sa-ai)" fill-opacity="0.95"></path><rect x="214" y="104" width="130" height="12" rx="6" fill="url(#pw-sa-ai)" fill-opacity="0.6"></rect><rect x="214" y="132" width="100" height="12" rx="6" fill="url(#pw-sa-ai)" fill-opacity="0.4"></rect><rect x="214" y="160" width="116" height="12" rx="6" fill="url(#pw-sa-ai)" fill-opacity="0.4"></rect><line x1="220" y1="240" x2="220" y2="272" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></line><circle cx="90" cy="320" r="22" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></circle><path d="M50 400 a40 36 0 0 1 80 0" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="180" cy="316" r="22" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></circle><path d="M140 396 a40 36 0 0 1 80 0" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="270" cy="316" r="22" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></circle><path d="M230 396 a40 36 0 0 1 80 0" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="360" cy="320" r="22" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></circle><path d="M320 400 a40 36 0 0 1 80 0" fill="none" stroke="url(#pw-sa-ai)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>',
        'development' => '<line x1="90" y1="90" x2="220" y2="60" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="90" x2="220" y2="140" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="90" x2="220" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="90" x2="220" y2="300" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="90" x2="220" y2="380" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="170" x2="220" y2="60" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="170" x2="220" y2="140" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="170" x2="220" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="170" x2="220" y2="300" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="170" x2="220" y2="380" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="250" x2="220" y2="60" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="250" x2="220" y2="140" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="250" x2="220" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="250" x2="220" y2="300" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="250" x2="220" y2="380" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="330" x2="220" y2="60" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="330" x2="220" y2="140" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="330" x2="220" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="330" x2="220" y2="300" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="90" y1="330" x2="220" y2="380" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="60" x2="350" y2="130" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="60" x2="350" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="60" x2="350" y2="310" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="140" x2="350" y2="130" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="140" x2="350" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="140" x2="350" y2="310" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="220" x2="350" y2="130" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="220" x2="350" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="220" x2="350" y2="310" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="300" x2="350" y2="130" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="300" x2="350" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="300" x2="350" y2="310" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="380" x2="350" y2="130" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="380" x2="350" y2="220" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><line x1="220" y1="380" x2="350" y2="310" stroke="url(#pw-sa-development)" stroke-opacity=".45" stroke-width="2"></line><circle cx="90" cy="90" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="90" cy="170" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="90" cy="250" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="90" cy="330" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="220" cy="60" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="220" cy="140" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="220" cy="220" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="220" cy="300" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="220" cy="380" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="350" cy="130" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="350" cy="220" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="350" cy="310" r="16" fill="#1a120b" stroke="url(#pw-sa-development)" stroke-width="4"></circle><circle cx="350" cy="220" r="9" fill="url(#pw-sa-development)" fill-opacity="1"></circle><circle cx="220" cy="220" r="8" fill="url(#pw-sa-development)" fill-opacity="1"></circle>',
        'automation' => '<rect x="30" y="60" width="120" height="84" rx="18" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><path d="M96 76 L76 106 L92 106 L84 130 L108 98 L92 98 Z" fill="url(#pw-sa-automation)" fill-opacity="1"></path><rect x="290" y="60" width="120" height="84" rx="18" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><path d="M350 78 L358 98 L378 104 L358 110 L350 130 L342 110 L322 104 L342 98 Z" fill="url(#pw-sa-automation)" fill-opacity="1"></path><rect x="290" y="270" width="120" height="84" rx="18" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><polyline points="326,312 344,330 376,296" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></polyline><rect x="30" y="270" width="120" height="84" rx="18" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><rect x="58" y="294" width="64" height="40" rx="6" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><polyline points="58,298 90,318 122,298" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></polyline><path d="M156 102 H276" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><polyline points="264,90 278,102 264,114" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></polyline><path d="M350 150 V258" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><polyline points="338,246 350,260 362,246" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></polyline><path d="M284 312 H164" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><polyline points="176,300 162,312 176,324" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></polyline><path d="M90 264 V156" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><polyline points="78,168 90,154 102,168" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></polyline><circle cx="220" cy="208" r="40" fill="none" stroke="url(#pw-sa-automation)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></circle><circle cx="220" cy="208" r="14" fill="url(#pw-sa-automation)" fill-opacity="1"></circle><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(0 220 208)"></line><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(45 220 208)"></line><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(90 220 208)"></line><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(135 220 208)"></line><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(180 220 208)"></line><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(225 220 208)"></line><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(270 220 208)"></line><line x1="220" y1="160" x2="220" y2="148" stroke="url(#pw-sa-automation)" stroke-width="12" stroke-linecap="round" transform="rotate(315 220 208)"></line>',
        'security' => '<rect x="30" y="60" width="180" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="84" width="120" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="108" width="200" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="132" width="150" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="156" width="90" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="180" width="170" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="204" width="130" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="228" width="190" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="252" width="110" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="276" width="160" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="300" width="140" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><rect x="30" y="324" width="100" height="10" rx="5" fill="url(#pw-sa-security)" fill-opacity="0.28"></rect><path d="M260 50 L370 90 V190 C370 268 318 320 260 350 C202 320 150 268 150 190 V90 Z" fill="#1a120b" stroke="url(#pw-sa-security)" stroke-width="5" stroke-linejoin="round"></path><rect x="226" y="180" width="68" height="56" rx="10" fill="url(#pw-sa-security)" fill-opacity="0.95"></rect><path d="M238 180 V160 a22 22 0 0 1 44 0 V180" fill="none" stroke="url(#pw-sa-security)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path><circle cx="260" cy="206" r="7" fill="#1a120b"></circle><line x1="20" y1="380" x2="420" y2="380" stroke="url(#pw-sa-security)" stroke-width="3"></line><rect x="20" y="370" width="400" height="20" fill="url(#pw-sa-security)" fill-opacity="0.12"></rect>',
        'hosting' => '<rect x="80" y="50" width="280" height="74" rx="14" fill="none" stroke="url(#pw-sa-hosting)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><circle cx="112" cy="87" r="8" fill="url(#pw-sa-hosting)" fill-opacity="1"></circle><circle cx="140" cy="87" r="8" fill="url(#pw-sa-hosting)" fill-opacity="0.5"></circle><line x1="230" y1="74" x2="230" y2="100" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="246" y1="74" x2="246" y2="100" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="262" y1="74" x2="262" y2="100" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="278" y1="74" x2="278" y2="100" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="294" y1="74" x2="294" y2="100" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="310" y1="74" x2="310" y2="100" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="326" y1="74" x2="326" y2="100" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><rect x="80" y="140" width="280" height="74" rx="14" fill="none" stroke="url(#pw-sa-hosting)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><circle cx="112" cy="177" r="8" fill="url(#pw-sa-hosting)" fill-opacity="1"></circle><circle cx="140" cy="177" r="8" fill="url(#pw-sa-hosting)" fill-opacity="0.5"></circle><line x1="230" y1="164" x2="230" y2="190" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="246" y1="164" x2="246" y2="190" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="262" y1="164" x2="262" y2="190" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="278" y1="164" x2="278" y2="190" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="294" y1="164" x2="294" y2="190" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="310" y1="164" x2="310" y2="190" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="326" y1="164" x2="326" y2="190" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><rect x="80" y="230" width="280" height="74" rx="14" fill="none" stroke="url(#pw-sa-hosting)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></rect><circle cx="112" cy="267" r="8" fill="url(#pw-sa-hosting)" fill-opacity="1"></circle><circle cx="140" cy="267" r="8" fill="url(#pw-sa-hosting)" fill-opacity="0.5"></circle><line x1="230" y1="254" x2="230" y2="280" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="246" y1="254" x2="246" y2="280" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="262" y1="254" x2="262" y2="280" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="278" y1="254" x2="278" y2="280" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="294" y1="254" x2="294" y2="280" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="310" y1="254" x2="310" y2="280" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="326" y1="254" x2="326" y2="280" stroke="url(#pw-sa-hosting)" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"></line><line x1="220" y1="304" x2="220" y2="340" fill="none" stroke="url(#pw-sa-hosting)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></line><circle cx="220" cy="372" r="32" fill="none" stroke="url(#pw-sa-hosting)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></circle><ellipse cx="220" cy="372" rx="14" ry="32" fill="none" stroke="url(#pw-sa-hosting)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></ellipse><line x1="188" y1="372" x2="252" y2="372" fill="none" stroke="url(#pw-sa-hosting)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></line>',
    );
    if (!isset($arts[$key])) {
        return '';
    }
    $id = 'pw-sa-' . $key . ('' !== $suffix ? '-' . sanitize_key($suffix) : '');
    $body = $arts[$key];
    if ($id !== 'pw-sa-' . $key) {
        $body = str_replace('url(#pw-sa-' . $key . ')', 'url(#' . $id . ')', $body);
    }
    return '<svg class="pw-svc-art__svg" viewBox="0 0 440 440" width="440" height="440" aria-hidden="true" focusable="false"><defs><linearGradient id="' . esc_attr($id) . '" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="440" y2="440"><stop offset="0%" style="stop-color:var(--a1)"/><stop offset="55%" style="stop-color:var(--a2)"/><stop offset="100%" style="stop-color:var(--a3)"/></linearGradient></defs>' . $body . '</svg>';
}

function pw_service_extra_defaults()
{
    return array(
        'webdesign' => array('type' => 'work'),
        'apps' => array(
            'type' => 'steps',
            'eyebrow' => 'How it works',
            'title' => 'From idea to the app stores',
            'items' => array(
                array('Idea and plan', 'We map out what your app must do and who it is for.'),
                array('Design the screens', 'Every screen is designed and clickable before we build.'),
                array('Build for Android and iOS', 'One codebase, tested on real phones.'),
                array('Launch and grow', 'We publish to both stores and help you get downloads.'),
            ),
        ),
        'ai' => array(
            'type' => 'steps',
            'eyebrow' => 'How a session works',
            'title' => 'Training built around the work you do',
            'items' => array(
                array('Before', 'We learn what your team does every day and pick the tasks AI can help with.'),
                array('During', 'Hands on practice on your own real tasks, with no jargon.'),
                array('After', 'You keep the notes, prompts and tools, plus a follow up to answer questions.'),
            ),
        ),
        'development' => array(
            'type' => 'chips',
            'eyebrow' => 'Our stack',
            'title' => 'The tools we build with',
            'items' => array('Python', 'Django', 'Rust', 'Vue', 'Flutter', 'PostgreSQL', 'REST APIs', 'LLMs', 'AI agents', 'Docker'),
        ),
        'automation' => array(
            'type' => 'compare',
            'eyebrow' => 'Before and after',
            'title' => 'What changes when the busy work runs itself',
            'before_title' => 'Before',
            'before' => array('Copying data between systems by hand', 'Answering the same emails again and again', 'Chasing invoices and follow ups yourself'),
            'after_title' => 'After',
            'after' => array('Data moves between your systems on its own', 'AI drafts replies for you to approve', 'Reminders and follow ups go out automatically'),
        ),
        'security' => array(
            'type' => 'steps',
            'eyebrow' => 'How a security audit works',
            'title' => 'Five steps, from scope to a safer system',
            'items' => array(
                array('Scope', 'We agree what to test, with your written permission.'),
                array('Scan', 'AI scans your sites, apps and servers for weak spots.'),
                array('Attack', 'We test the gaps the way a real attacker would.'),
                array('Report', 'Every finding ranked by risk, in plain language.'),
                array('Fix and retest', 'We help fix each finding, then test again.'),
            ),
        ),
        'hosting' => array(
            'type' => 'checklist',
            'eyebrow' => 'Included with your hosting',
            'title' => 'Everything your website needs to stay online',
            'items' => array('SSL certificate', 'Backups', 'Software updates', 'Security hardening', 'Monitoring', 'Looked after by developers'),
        ),
    );
}

function pw_service_extra_fields($key)
{
    $defaults = pw_service_extra_defaults();
    if (!isset($defaults[$key]) || 'work' === $defaults[$key]['type']) {
        return array();
    }
    $d = $defaults[$key];
    $p = 'sp_' . $key . '_';
    $f = array(
        $p . 'extra_enable' => pw_f('checkbox', 'Extra section: show it', true),
        $p . 'extra_eyebrow' => pw_f('text', 'Extra section: small label', $d['eyebrow']),
        $p . 'extra_title' => pw_f('text', 'Extra section: heading', $d['title']),
    );
    if ('steps' === $d['type']) {
        for ($n = 1; $n <= 6; $n++) {
            $item = isset($d['items'][$n - 1]) ? $d['items'][$n - 1] : array('', '');
            $f[$p . "extra_{$n}_title"] = pw_f('text', "Extra section: step {$n} title (empty hides it)", $item[0]);
            $f[$p . "extra_{$n}_text"] = pw_f('textarea', "Extra section: step {$n} text", $item[1]);
        }
    } elseif ('compare' === $d['type']) {
        $f[$p . 'extra_before_title'] = pw_f('text', 'Extra section: left heading', $d['before_title']);
        $f[$p . 'extra_before'] = pw_f('textarea', 'Extra section: left list (one per line)', implode("\n", $d['before']));
        $f[$p . 'extra_after_title'] = pw_f('text', 'Extra section: right heading', $d['after_title']);
        $f[$p . 'extra_after'] = pw_f('textarea', 'Extra section: right list (one per line)', implode("\n", $d['after']));
    } else {
        $f[$p . 'extra_items'] = pw_f('textarea', 'Extra section: items (one per line)', implode("\n", $d['items']));
    }
    return $f;
}

function pw_service_lines($mod)
{
    $lines = preg_split('/\r\n|\r|\n/', pw_text($mod));
    return array_values(array_filter(array_map('trim', $lines), 'strlen'));
}

function pw_service_extra($key)
{
    $defaults = pw_service_extra_defaults();
    if (!isset($defaults[$key])) {
        return array();
    }
    $type = $defaults[$key]['type'];
    if ('work' === $type) {
        return array('type' => 'work');
    }
    if (!pw_on(pw_sp_key($key, 'extra_enable'))) {
        return array();
    }
    $extra = array(
        'type' => $type,
        'eyebrow_key' => pw_sp_key($key, 'extra_eyebrow'),
        'title' => pw_sp_text($key, 'extra_title'),
    );
    if ('steps' === $type) {
        $items = array();
        for ($n = 1; $n <= 6; $n++) {
            $title = pw_sp_text($key, "extra_{$n}_title");
            if ('' === $title) {
                continue;
            }
            $items[] = array('title' => $title, 'text' => pw_sp_text($key, "extra_{$n}_text"));
        }
        $extra['items'] = $items;
        return empty($items) ? array() : $extra;
    }
    if ('compare' === $type) {
        $extra['before_title'] = pw_sp_text($key, 'extra_before_title');
        $extra['before'] = pw_service_lines(pw_sp_key($key, 'extra_before'));
        $extra['after_title'] = pw_sp_text($key, 'extra_after_title');
        $extra['after'] = pw_service_lines(pw_sp_key($key, 'extra_after'));
        return (empty($extra['before']) && empty($extra['after'])) ? array() : $extra;
    }
    $extra['items'] = pw_service_lines(pw_sp_key($key, 'extra_items'));
    return empty($extra['items']) ? array() : $extra;
}
