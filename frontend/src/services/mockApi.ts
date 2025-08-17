
export function delay(ms:number){ return new Promise(res => setTimeout(res, ms)) }

export async function fetchCampaigns(){
  await delay(400)
  return [
    { id:'1', title:'Education for Underprivileged Children', category:'Education', department:'Engineering', image:'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&h=400&fit=crop', raised:12000, goal:30000, match:50, daysLeft:20, createdAt:'2025-07-20' },
    { id:'2', title:'Urban Greening Initiative', category:'Environment', department:'Sustainability', image:'https://images.unsplash.com/photo-1482192596544-9eb780fc7f66?w=800&h=400&fit=crop', raised:22000, goal:50000, match:30, daysLeft:12, createdAt:'2025-07-28' },
    { id:'3', title:'Health Screening Camps', category:'Health', department:'HR', image:'https://images.unsplash.com/photo-1516726817505-f5ed825624d8?w=800&h=400&fit=crop', raised:5400, goal:20000, match:60, daysLeft:35, createdAt:'2025-08-02' },
  ]
}
