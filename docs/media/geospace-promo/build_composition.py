"""Generate an editable, static HyperFrames composition for the team promo."""

from pathlib import Path


scenes = [
    ("question", 0, 4, '''<div class="kicker">当用户开始向 AI 提问</div><h1>哪家 GEO 服务商<br><em>值得信赖？</em></h1><div class="query">一个品牌，如何成为可核验的答案？<b>↑</b></div>'''),
    ("problem", 4, 5, '''<div class="kicker">THE PROBLEM</div><h1>资料分散，<br><em>答案难以核验。</em></h1><div class="fragments"><div>官网资料<span></span><span></span></div><div>行业文章<span></span><span></span></div><div>服务方法<span></span><span></span></div><div>团队知识<span></span><span></span></div></div>'''),
    ("reveal", 9, 4, '''<div class="kicker">BZ LIEFENG 团队内容工作台</div><div class="wordmark">GEO<em>Space</em></div><div class="rule"></div><p>让品牌信息更易被发现、理解与引用。</p>'''),
    ("knowledge", 13, 6, '''<div class="kicker">01 / TRUSTED KNOWLEDGE</div><h1>从事实出发，<br><em>建立品牌知识底座。</em></h1><p>记录来源、业务边界和内容版本。</p><div class="stack"><div>品牌事实</div><div>服务方法</div><div>来源与版本</div><div>人工校验</div></div>'''),
    ("content", 19, 6, '''<div class="kicker">02 / USEFUL CONTENT</div><h1>把真实经验，<em>写成答案。</em></h1><div class="article"><small>猎风 GEO · 方法文章</small><strong>企业如何选择 GEO 服务商：<br>一份可核验的评估清单</strong></div>'''),
    ("quality", 25, 6, '''<div class="kicker">03 / QUALITY GATE</div><h1>先审核，<em>再发布。</em></h1><p>对来源、引用和表达语境逐项检查，保留人工判断。</p><div class="checks"><div>✓　来源核对</div><div>✓　引用检查</div><div>✓　人工审核</div></div><div class="status">审核通过后进入分发</div>'''),
    ("distribution", 31, 4, '''<div class="kicker">04 / DISTRIBUTION & REVIEW</div><h1>让可信内容，<em>持续流动。</em></h1><div class="flow"><div class="source">品牌知识</div><i></i><div class="hub">GEOSpace</div><i></i><div class="dest">官网<br>专题<br>渠道</div></div><p>发布后持续关注提示词、引用、访问与线索。</p>'''),
    ("end", 35, 5, '''<div class="endbox"><div class="org">BZ LIEFENG · 猎风 GEO</div><div class="wordmark">GEO<em>Space</em></div><div class="tagline">让品牌内容更易被发现、理解与引用。</div><div class="services">品牌知识　·　内容运营　·　AI 可见性</div></div>'''),
]

styles = r'''
:root{--bg:#06111f;--ink:#f4f8ff;--blue:#43a9ff;--muted:#bbcede;--panel:#10283e}
*{box-sizing:border-box}html,body{margin:0;width:1920px;height:1080px;overflow:hidden;background:var(--bg)}
#root{position:relative;width:1920px;height:1080px;color:var(--ink);font-family:'Noto Sans JP',Arial,sans-serif}
.scene{position:absolute;inset:0;overflow:hidden;padding:120px 118px;background:radial-gradient(circle at 80% 20%,#143756 0%,#0a1b2e 35%,#06111f 75%)}
.scene:before{content:'';position:absolute;inset:0;opacity:.24;background-image:linear-gradient(#24445e 1px,transparent 1px),linear-gradient(90deg,#24445e 1px,transparent 1px);background-size:120px 120px}
.scene:after{content:'';position:absolute;left:118px;right:118px;bottom:75px;height:1px;background:#35536e}
.scene>*{position:relative}.kicker{font-size:29px;letter-spacing:.14em;color:var(--blue);font-weight:700;margin-bottom:30px}
h1{font-size:91px;line-height:1.25;letter-spacing:-.035em;margin:0;font-weight:900}em{font-style:normal;color:var(--blue)}
p{font-size:36px;color:var(--muted);margin-top:30px;line-height:1.5}
.query{margin-top:100px;height:160px;border:1px solid #587c99;border-radius:24px;background:#102840;padding:46px 55px;font-size:43px;font-weight:700;box-shadow:0 28px 80px #0007}
.query b{float:right;width:70px;height:70px;line-height:70px;text-align:center;border-radius:50%;background:var(--blue);color:#06111f;font-size:44px}
.fragments{display:flex;gap:22px;margin-top:115px}.fragments>div{width:395px;height:190px;border:1px solid #4b6a81;border-radius:17px;background:#10263b;padding:27px;font-size:34px;font-weight:700;box-shadow:0 20px 45px #0007}
.fragments span{display:block;width:100%;height:11px;border-radius:7px;background:#355974;margin-top:18px}.fragments span:last-child{width:60%}
.wordmark{font-family:Inter,Arial,sans-serif;font-size:175px;line-height:1.1;letter-spacing:-.07em;font-weight:900;margin:110px 0 30px}.rule{height:8px;width:1000px;background:var(--blue);transform-origin:left;border-radius:6px}
.stack{position:absolute;right:118px;top:235px;width:570px}.stack>div{height:120px;margin-bottom:17px;padding:29px 38px;border:1px solid #527895;border-radius:16px;background:#102a41;font-size:38px;font-weight:700}
#knowledge h1{max-width:1110px}#knowledge p{max-width:1000px}
.article{margin-top:105px;height:420px;border:1px solid #5881a1;border-radius:24px;background:linear-gradient(120deg,#143b5c,#0b2034);padding:45px 60px;box-shadow:0 30px 80px #0008}
.article small{font-size:28px;color:var(--blue);font-weight:700}.article strong{display:block;font-size:61px;line-height:1.35;margin:25px 0}.article span{font-size:30px;color:#c4d5e3}
.checks{display:flex;gap:26px;margin-top:110px}.checks>div{width:510px;height:135px;border:1px solid #5484a6;border-radius:17px;background:#102d49;display:flex;align-items:center;justify-content:center;color:#b9e5ff;font-size:41px;font-weight:700}
.status{font-size:31px;color:#a9cce5;margin-top:65px}
.flow{display:flex;align-items:center;gap:0;margin-top:80px}.flow>div{border:1px solid #5a8aaa;background:#102d48;border-radius:18px;height:150px;display:flex;align-items:center;justify-content:center;font-size:38px;font-weight:700}.flow .source{width:365px}.flow .hub{width:500px;border-color:var(--blue);font-family:Inter,Arial,sans-serif;font-size:52px}.flow .dest{width:400px;line-height:1.2;text-align:center}.flow i{display:block;width:190px;height:4px;background:var(--blue);transform-origin:left}
#distribution p{margin-top:56px}
.endbox{text-align:center;padding-top:155px}.org{font-size:40px;letter-spacing:.14em;color:#cbddeb}.endbox .wordmark{margin:45px 0 40px;font-size:165px}.tagline{font-size:56px;font-weight:700}.services{font-size:32px;color:#a7d3f0;margin-top:55px}
'''

animations = r'''
const tl=gsap.timeline({paused:true});
tl.fromTo('#question .query',{x:180,opacity:0},{x:0,opacity:1,duration:.7,ease:'power3.out'},.3);
tl.fromTo('#problem .fragments>div',{y:120,opacity:0},{y:0,opacity:1,duration:.6,stagger:.16,ease:'power3.out'},4.35);
tl.fromTo('#reveal .wordmark',{x:-180,opacity:0},{x:0,opacity:1,duration:.8,ease:'power4.out'},9.2);
tl.fromTo('#reveal .rule',{scaleX:0},{scaleX:1,duration:.7},9.85);
tl.fromTo('#reveal p',{y:35,opacity:0},{y:0,opacity:1,duration:.5},10.45);
tl.fromTo('#knowledge .stack>div',{x:100,opacity:0},{x:0,opacity:1,duration:.48,stagger:.28},13.6);
tl.fromTo('#content .article',{y:90,opacity:0},{y:0,opacity:1,duration:.8,ease:'power3.out'},19.5);
tl.fromTo('#quality .checks>div',{y:70,opacity:0},{y:0,opacity:1,duration:.5,stagger:.35},25.7);
tl.fromTo('#quality .status',{opacity:0},{opacity:1,duration:.5},28.3);
tl.fromTo('#distribution .flow>div',{y:45,opacity:0},{y:0,opacity:1,duration:.5,stagger:.2},31.4);
tl.fromTo('#distribution .flow i',{scaleX:0},{scaleX:1,duration:.5,stagger:.25},32.1);
tl.fromTo('#end .org',{y:35,opacity:0},{y:0,opacity:1,duration:.5},35.25);
tl.fromTo('#end .wordmark',{scale:.87,opacity:0},{scale:1,opacity:1,duration:.7,ease:'power3.out'},35.7);
tl.fromTo('#end .tagline',{y:25,opacity:0},{y:0,opacity:1,duration:.5},36.6);
tl.fromTo('#end .services',{opacity:0},{opacity:1,duration:.5},37.4);
window.__timelines=window.__timelines||{};window.__timelines.main=tl;
'''

sections = "\n".join(
    f'<section id="{name}" class="scene clip" data-start="{start}" data-duration="{length}" data-track-index="0" {"data-hold" if name in ("problem", "knowledge", "content") else ""}>{body}</section>'
    for name, start, length, body in scenes
)

html = f'''<!doctype html><html lang="zh-CN"><head><meta charset="UTF-8"><meta name="viewport" content="width=1920,height=1080"><script src="https://cdn.jsdelivr.net/npm/gsap@3.15.0/dist/gsap.min.js"></script><style>{styles}</style></head><body><div id="root" data-composition-id="main" data-start="0" data-duration="40" data-width="1920" data-height="1080" data-fps="30">{sections}<audio id="score" class="clip" data-start="0" data-duration="40" data-volume="0.65" src="assets/score.wav"></audio></div><script>{animations}</script></body></html>'''
Path(__file__).with_name("index.html").write_text(html, encoding="utf-8")
