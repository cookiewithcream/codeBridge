const UI = {
  header() {
    const loggedIn = !!localStorage.getItem("cb-demo-user");
    document.getElementById("app-header").innerHTML = `
    <nav class="navbar navbar-expand-lg topbar sticky-top"><div class="container-fluid px-lg-4">
      <a class="navbar-brand brand" href="index.html"><span class="brand-mark"><i class="bi bi-code-slash"></i></span>Code<span>Bridge</span></a>
      <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#topNav"><i class="bi bi-list"></i></button>
      <div class="collapse navbar-collapse" id="topNav"><form class="search-form mx-lg-auto my-3 my-lg-0" action="index.html"><i class="bi bi-search"></i><input name="q" placeholder="Search questions, tags, or keywords..."></form>
      <div class="d-flex align-items-center gap-3 ms-lg-auto"><a class="nav-icon" href="notifications.html"><i class="bi bi-bell"></i></a><button class="nav-icon" id="themeToggle" title="Toggle theme"><i class="bi bi-moon-stars"></i></button>
      ${loggedIn ? `<a class="avatar-btn d-grid text-decoration-none" style="place-items:center" href="profile.html">CB</a><button class="btn btn-outline-light btn-sm" id="logoutButton">Log out</button>` : `<a class="btn btn-outline-light btn-sm" href="login.html">Log in</a><a class="btn btn-accent btn-sm" href="register.html">Join community</a>`}
      </div></div></div></nav>`;
    const saved = localStorage.getItem("cb-theme") || "light"; document.body.classList.toggle("dark",saved==="dark");
    document.getElementById("themeToggle")?.addEventListener("click",()=>{const dark=!document.body.classList.contains("dark");document.body.classList.toggle("dark",dark);localStorage.setItem("cb-theme",dark?"dark":"light");});
    document.getElementById("logoutButton")?.addEventListener("click",()=>{localStorage.removeItem("cb-demo-user");location.href="index.html";});
  },
  sidebar(active="") {
    const el=document.getElementById("app-sidebar"); if(!el)return;
    el.innerHTML=`<aside class="sidebar"><div class="side-label">MENU</div>
    <a class="side-link ${active==="home"?"active":""}" href="index.html"><i class="bi bi-house-door"></i> Home</a>
    <a class="side-link" href="index.html?sort=trending"><i class="bi bi-fire"></i> Trending</a>
    <a class="side-link" href="index.html?sort=newest"><i class="bi bi-chat-square-text"></i> Questions</a>
    <a class="side-link" href="tags.html"><i class="bi bi-tags"></i> Tags</a><a class="side-link" href="community.html"><i class="bi bi-people"></i> Community</a>
    <a class="side-link" href="bookmarks.html"><i class="bi bi-bookmark"></i> Bookmarks</a><div class="side-divider"></div>
    <div class="community-promo"><div class="promo-icon"><i class="bi bi-people"></i></div><h6>Grow together</h6><p>Share your knowledge and help developers worldwide.</p><a href="community.html" class="btn btn-light btn-sm w-100">Explore community</a></div></aside>`;
  },
  footer(){document.getElementById("app-footer").innerHTML=`<footer class="site-footer">© ${new Date().getFullYear()} CodeBridge · Built for developers, by developers.</footer>`;},
  message(target,text,type="danger"){const el=document.getElementById(target);if(el)el.innerHTML=`<div class="alert alert-${type}" role="alert">${escapeHTML(text)}</div>`;},
  questionCard(q){return `<article class="question-card"><div class="vote-column"><button class="vote-btn" data-vote="${q.id}" data-value="1" aria-label="Upvote"><i class="bi bi-chevron-up"></i></button><span class="vote-count">${q.score??0}</span><span class="vote-label">votes</span><button class="vote-btn" data-vote="${q.id}" data-value="-1" aria-label="Downvote"><i class="bi bi-chevron-down"></i></button></div><div class="question-content"><div class="d-flex justify-content-between gap-2"><a class="question-title" href="question.html?id=${q.id}">${escapeHTML(q.title)}</a><button class="vote-btn" data-bookmark="${q.id}" title="Bookmark"><i class="bi bi-bookmark-plus"></i></button></div><p class="question-desc">${escapeHTML(q.body||"")}</p><div>${(q.tags||[]).map(t=>`<a class="tag" href="index.html?q=${encodeURIComponent(t)}">#${escapeHTML(t)}</a>`).join("")}</div><div class="question-meta"><strong>${escapeHTML(q.author?.name||q.author_name||"Community member")}</strong><span class="${q.answer_count?"answered":""}">${q.answer_count||0} answers</span><span>${q.views||0} views</span><span class="ms-auto"><i class="bi bi-clock"></i> ${q.created_at?new Date(q.created_at).toLocaleDateString():"Recently"}</span></div></div></article>`;}
};
function escapeHTML(value){return String(value??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));}
document.addEventListener("DOMContentLoaded",()=>{UI.header();UI.sidebar(document.body.dataset.page);UI.footer();});