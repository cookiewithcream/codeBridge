// Frontend API adapter. Endpoint paths and payloads are documented in BACKEND_HANDOFF.md.
const API = (() => {
  const base = window.CODEBRIDGE_CONFIG.API_BASE_URL.replace(/\/$/, "");
  async function request(path, options = {}) {
    const response = await fetch(`${base}${path}`, {
      credentials: "include",
      headers: { "Content-Type": "application/json", ...(options.headers || {}) },
      ...options
    });
    const payload = response.status === 204 ? null : await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(payload.message || `Request failed (${response.status})`);
    return payload;
  }
  const demo = window.CODEBRIDGE_CONFIG.DEMO_MODE;
  const demoQuestions = [
    {id:1,title:"How can I optimize React component rendering?",body:"I have a large dashboard with several nested components. What are the best ways to reduce unnecessary re-renders?",language:"en",author:{name:"Sarah Ahmed"},score:24,answer_count:5,views:312,tags:["react","javascript"],created_at:"2026-12-05T10:20:00Z"},
    {id:2,title:"أفضل طريقة لتنظيم مشروع Laravel كبير؟",body:"أعمل على مشروع Laravel وأريد طريقة مناسبة لتنظيم الخدمات والطبقات والاختبارات.",language:"ar",author:{name:"Omar Hassan"},score:18,answer_count:3,views:204,tags:["php","architecture"],created_at:"2026-12-04T09:00:00Z"},
    {id:3,title:"When should I use indexes in MySQL?",body:"I understand basic indexes, but I am unsure how to choose composite indexes for common queries.",language:"en",author:{name:"Mina George"},score:12,answer_count:0,views:98,tags:["mysql","database"],created_at:"2026-12-03T13:00:00Z"}
  ];
  const demoTags = [{name:"javascript",count:128},{name:"python",count:94},{name:"react",count:76},{name:"php",count:58},{name:"mysql",count:42},{name:"security",count:31}];
  return {
    async getQuestions(params={}) {
      if(demo) return {data: demoQuestions.filter(q => (!params.q || (q.title+" "+q.body).toLowerCase().includes(params.q.toLowerCase())) && (!params.language || params.language==="all" || q.language===params.language))};
      const query = new URLSearchParams(params).toString(); return request(`/questions${query ? `?${query}` : ""}`);
    },
    async getQuestion(id) { if(demo) return {data:demoQuestions.find(q=>q.id===Number(id))}; return request(`/questions/${id}`); },
    async getTags() { if(demo) return {data:demoTags}; return request("/tags"); },
    async getStats() { if(demo) return {data:{users:1248,questions:386,answers:912}}; return request("/stats"); },
    async getAnswers(id) { if(demo) return {data:[{id:1,body:"Start by profiling with React DevTools, then memoize only components whose props remain stable.",author:{name:"Code Mentor"},created_at:"2026-12-05T12:00:00Z"}]}; return request(`/questions/${id}/answers`); },
    async login(data) { return request("/auth/login",{method:"POST",body:JSON.stringify(data)}); },
    async register(data) { return request("/auth/register",{method:"POST",body:JSON.stringify(data)}); },
    async createQuestion(data) { return request("/questions",{method:"POST",body:JSON.stringify(data)}); },
    async createAnswer(id,data) { return request(`/questions/${id}/answers`,{method:"POST",body:JSON.stringify(data)}); },
    async vote(id,value) { return request(`/questions/${id}/votes`,{method:"POST",body:JSON.stringify({value})}); },
    async bookmark(id) { return request(`/questions/${id}/bookmark`,{method:"POST"}); },
    async getBookmarks() { return request("/me/bookmarks"); },
    async getNotifications() { return request("/me/notifications"); },
    async getMembers() { return request("/users"); },
    async getProfile() { return request("/me"); },
    async updateProfile(data) { return request("/me",{method:"PATCH",body:JSON.stringify(data)}); }
  };
})();