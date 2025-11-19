<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Online Portfolio - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen p-6">
  <div class="max-w-6xl mx-auto">
    <header class="mb-6">
      <h1 class="text-3xl font-bold">Online Portfolio — Admin Interface</h1>
      <p class="text-gray-600">Manage Profile, Skills, Projects, Hobbies, and Contacts</p>
    </header>

    <nav class="mb-4">
      <button class="tab-btn px-4 py-2 mr-2 rounded bg-white border" data-tab="profile">Profile</button>
      <button class="tab-btn px-4 py-2 mr-2 rounded bg-white border" data-tab="skills">Skills</button>
      <button class="tab-btn px-4 py-2 mr-2 rounded bg-white border" data-tab="projects">Projects</button>
      <button class="tab-btn px-4 py-2 mr-2 rounded bg-white border" data-tab="hobbies">Hobbies</button>
      <button class="tab-btn px-4 py-2 mr-2 rounded bg-white border" data-tab="contacts">Contacts</button>
    </nav>

    <main>
      <!-- PROFILE -->
      <section id="profile" class="tab hidden bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Profile</h2>
        <form id="profileForm" class="space-y-3 max-w-2xl">
          <input type="hidden" name="id" />
          <div>
            <label class="block text-sm">Full name</label>
            <input name="fullname" class="w-full border p-2 rounded" />
          </div>
          <div>
            <label class="block text-sm">Headline</label>
            <input name="headline" class="w-full border p-2 rounded" />
          </div>
          <div>
            <label class="block text-sm">Bio</label>
            <textarea name="bio" class="w-full border p-2 rounded"></textarea>
          </div>
          <div class="flex gap-3">
            <input name="email" placeholder="Email" class="border p-2 rounded" />
            <input name="phone" placeholder="Phone" class="border p-2 rounded" />
            <input name="location" placeholder="Location" class="border p-2 rounded" />
          </div>
          <div>
            <button class="bg-blue-600 text-white px-4 py-2 rounded" type="submit">Save Profile</button>
            <span id="profileMsg" class="ml-3"></span>
          </div>
        </form>
      </section>

      <!-- SKILLS -->
      <section id="skills" class="tab hidden bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Skills</h2>
        <form id="skillForm" class="mb-4 flex gap-2">
          <input name="name" placeholder="Skill name" class="border p-2 rounded flex-1" />
          <input name="proficiency" type="number" min="0" max="100" placeholder="0-100" class="border p-2 rounded w-32" />
          <select name="type" class="border p-2 rounded">
            <option value="technical">Technical</option>
            <option value="soft">Soft</option>
          </select>
          <button class="bg-green-600 text-white px-4 py-2 rounded">Add</button>
        </form>
        <div id="skillsList" class="space-y-2"></div>
      </section>

      <!-- PROJECTS -->
      <section id="projects" class="tab hidden bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Projects</h2>
        <form id="projectForm" class="mb-4 space-y-2 max-w-2xl">
          <input name="title" placeholder="Project title" class="w-full border p-2 rounded" />
          <textarea name="description" placeholder="Short description" class="w-full border p-2 rounded"></textarea>
          <div class="flex gap-2">
            <input name="link" placeholder="Link (optional)" class="border p-2 rounded flex-1" />
            <input name="tech_stack" placeholder="Tech stack" class="border p-2 rounded w-56" />
          </div>
          <button class="bg-green-600 text-white px-4 py-2 rounded">Add Project</button>
        </form>
        <div id="projectsList" class="space-y-4"></div>
      </section>

      <!-- HOBBIES -->
      <section id="hobbies" class="tab hidden bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Hobbies</h2>
        <form id="hobbyForm" class="mb-4 flex gap-2">
          <input name="name" placeholder="Hobby" class="border p-2 rounded flex-1" />
          <input name="description" placeholder="Short desc" class="border p-2 rounded flex-1" />
          <button class="bg-green-600 text-white px-4 py-2 rounded">Add</button>
        </form>
        <div id="hobbiesList" class="space-y-2"></div>
      </section>

      <!-- CONTACTS -->
      <section id="contacts" class="tab hidden bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Contacts / Messages</h2>
        <div id="contactsList" class="space-y-2"></div>
      </section>
    </main>
  </div>

<script>
const apiBase = './api';

// simple tab navigation
document.querySelectorAll('.tab-btn').forEach(btn=>{
  btn.addEventListener('click', ()=> {
    document.querySelectorAll('.tab').forEach(t=>t.classList.add('hidden'));
    document.getElementById(btn.dataset.tab).classList.remove('hidden');
  });
});
// open profile by default
document.querySelector('.tab-btn[data-tab="profile"]').click();

/* ---------- PROFILE ---------- */
async function loadProfile(){
  const res = await fetch(`${apiBase}/profile_api.php?action=read`);
  const json = await res.json();
  if (json.status === 'success') {
    const p = json.data;
    const f = document.getElementById('profileForm');
    f.id.value = p.id;
    f.fullname.value = p.fullname || '';
    f.headline.value = p.headline || '';
    f.bio.value = p.bio || '';
    f.email.value = p.email || '';
    f.phone.value = p.phone || '';
    f.location.value = p.location || '';
  }
}
document.getElementById('profileForm').addEventListener('submit', async (e)=>{
  e.preventDefault();
  const form = e.target;
  const data = {
    id: form.id.value,
    fullname: form.fullname.value,
    headline: form.headline.value,
    bio: form.bio.value,
    email: form.email.value,
    phone: form.phone.value,
    location: form.location.value
  };
  const res = await fetch(`${apiBase}/profile_api.php?action=update`, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(data)
  });
  const json = await res.json();
  document.getElementById('profileMsg').textContent = json.status === 'success' ? 'Saved.' : 'Error';
  setTimeout(()=>document.getElementById('profileMsg').textContent='',2000);
  loadProfile();
});

/* ---------- SKILLS ---------- */
async function loadSkills(){
  const res = await fetch(`${apiBase}/skills_api.php?action=read`);
  const json = await res.json();
  const list = document.getElementById('skillsList');
  list.innerHTML = '';
  if (json.status === 'success') {
    json.data.forEach(s=>{
      const el = document.createElement('div');
      el.className = 'p-3 border rounded flex justify-between items-center';
      el.innerHTML = `<div>
          <div class="font-semibold">${escapeHtml(s.name)} <span class="text-sm text-gray-500">(${s.type})</span></div>
          <div class="text-sm text-gray-600">Proficiency: ${s.proficiency}</div>
        </div>
        <div class="flex gap-2">
          <button class="btn-edit px-3 py-1 border rounded" data-id="${s.id}">Edit</button>
          <button class="btn-del px-3 py-1 border rounded" data-id="${s.id}">Delete</button>
        </div>`;
      list.appendChild(el);
    });
    // attach events
    document.querySelectorAll('.btn-del').forEach(b=>{
      b.addEventListener('click', async ()=> {
        if (!confirm('Delete this skill?')) return;
        const id = b.dataset.id;
        const r = await fetch(`${apiBase}/skills_api.php?action=delete&id=${id}`);
        const j = await r.json();
        if (j.status === 'success') loadSkills(); else alert('Delete failed');
      });
    });
    // edit handler (simple prompt for demo)
    document.querySelectorAll('.btn-edit').forEach(b=>{
      b.addEventListener('click', async ()=> {
        const id = b.dataset.id;
        const name = prompt('New name?');
        if (!name) return;
        const prof = prompt('Proficiency (0-100)?', '70');
        const type = prompt('Type (technical/soft)?', 'technical');
        const resp = await fetch(`${apiBase}/skills_api.php?action=update`, {
          method:'POST', headers:{'Content-Type':'application/json'},
          body: JSON.stringify({id, name, proficiency:prof, type})
        });
        const j = await resp.json();
        if (j.status === 'success') loadSkills(); else alert('Update failed');
      });
    });
  }
}

document.getElementById('skillForm').addEventListener('submit', async (e)=>{
  e.preventDefault();
  const fd = new FormData(e.target);
  const data = Object.fromEntries(fd.entries());
  const res = await fetch(`${apiBase}/skills_api.php?action=add`, {
    method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(data)
  });
  const j = await res.json();
  if (j.status === 'success') {
    e.target.reset();
    loadSkills();
  } else alert('Add failed');
});

/* ---------- PROJECTS ---------- */
async function loadProjects(){
  const res = await fetch(`${apiBase}/projects_api.php?action=read`);
  const json = await res.json();
  const list = document.getElementById('projectsList'); list.innerHTML = '';
  if (json.status === 'success') {
    json.data.forEach(p=>{
      const el = document.createElement('div');
      el.className = 'p-3 border rounded';
      el.innerHTML = `<div class="flex justify-between">
        <div>
          <div class="font-semibold">${escapeHtml(p.title)}</div>
          <div class="text-sm">${escapeHtml(p.description || '')}</div>
          <div class="text-xs text-gray-500">Tech: ${escapeHtml(p.tech_stack || '')} • <a href="${p.link || '#'}" target="_blank">${p.link ? 'Link' : ''}</a></div>
        </div>
        <div class="flex gap-2">
          <button class="proj-edit px-3 py-1 border rounded" data-id="${p.id}">Edit</button>
          <button class="proj-del px-3 py-1 border rounded" data-id="${p.id}">Delete</button>
        </div>
      </div>`;
      list.appendChild(el);
    });
    document.querySelectorAll('.proj-del').forEach(b=>{
      b.addEventListener('click', async ()=> {
        if(!confirm('Delete project?')) return;
        const r = await fetch(`${apiBase}/projects_api.php?action=delete&id=${b.dataset.id}`);
        const j = await r.json(); if(j.status === 'success') loadProjects(); else alert('Delete failed');
      });
    });
    document.querySelectorAll('.proj-edit').forEach(b=>{
      b.addEventListener('click', async ()=> {
        const id = b.dataset.id;
        const title = prompt('New title?'); if(!title) return;
        const description = prompt('New description?','');
        const link = prompt('New link?','');
        const tech = prompt('Tech stack?','');
        const resp = await fetch(`${apiBase}/projects_api.php?action=update`, {
          method:'POST', headers:{'Content-Type':'application/json'},
          body: JSON.stringify({id, title, description, link, tech_stack:tech})
        });
        const j = await resp.json(); if(j.status === 'success') loadProjects(); else alert('Update failed');
      });
    });
  }
}
document.getElementById('projectForm').addEventListener('submit', async (e)=>{
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  const res = await fetch(`${apiBase}/projects_api.php?action=add`, {
    method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(data)
  });
  const j = await res.json();
  if (j.status === 'success') { e.target.reset(); loadProjects(); } else alert('Add failed');
});

/* ---------- HOBBIES ---------- */
async function loadHobbies(){
  const res = await fetch(`${apiBase}/hobbies_api.php?action=read`);
  const json = await res.json();
  const list = document.getElementById('hobbiesList'); list.innerHTML = '';
  if (json.status === 'success') {
    json.data.forEach(h=>{
      const el = document.createElement('div');
      el.className = 'p-2 border rounded flex justify-between';
      el.innerHTML = `<div><div class="font-semibold">${escapeHtml(h.name)}</div><div class="text-sm">${escapeHtml(h.description||'')}</div></div>
      <div class="flex gap-2"><button class="hob-del px-3 py-1 border rounded" data-id="${h.id}">Delete</button></div>`;
      list.appendChild(el);
    });
    document.querySelectorAll('.hob-del').forEach(b=>{
      b.addEventListener('click', async ()=> {
        if (!confirm('Delete hobby?')) return;
        const id = b.dataset.id;
        const r = await fetch(`${apiBase}/hobbies_api.php?action=delete&id=${id}`);
        const j = await r.json(); if (j.status === 'success') loadHobbies(); else alert('Delete failed');
      });
    });
  }
}
document.getElementById('hobbyForm').addEventListener('submit', async (e)=>{
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  const res = await fetch(`${apiBase}/hobbies_api.php?action=add`, {
    method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(data)
  });
  const j = await res.json();
  if (j.status === 'success') { e.target.reset(); loadHobbies(); } else alert('Add failed');
});

/* ---------- CONTACTS ---------- */
async function loadContacts(){
  const res = await fetch(`${apiBase}/contacts_api.php?action=read`);
  const json = await res.json();
  const list = document.getElementById('contactsList'); list.innerHTML = '';
  if (json.status === 'success') {
    json.data.forEach(c=>{
      const el = document.createElement('div');
      el.className = 'p-3 border rounded';
      el.innerHTML = `<div class="flex justify-between">
        <div>
          <div class="font-semibold">${escapeHtml(c.name)} • <span class="text-xs text-gray-500">${c.email}</span></div>
          <div class="text-sm">${escapeHtml(c.message)}</div>
        </div>
        <div><button class="contact-del px-3 py-1 border rounded" data-id="${c.id}">Delete</button></div>
      </div>`;
      list.appendChild(el);
    });
    document.querySelectorAll('.contact-del').forEach(b=>{
      b.addEventListener('click', async ()=> {
        if (!confirm('Delete message?')) return;
        const r = await fetch(`${apiBase}/contacts_api.php?action=delete&id=${b.dataset.id}`);
        const j = await r.json(); if(j.status==='success') loadContacts(); else alert('Delete failed');
      });
    });
  }
}

/* UTIL */
function escapeHtml(unsafe) {
    if (!unsafe) return '';
    return unsafe.replace(/[&<"']/g, function(m) {
      return ({'&':'&amp;','<':'&lt;','"':'&quot;',"'":'&#039;'})[m];
    });
}

/* initial load */
loadProfile(); loadSkills(); loadProjects(); loadHobbies(); loadContacts();

</script>
</body>
</html>
