import React from 'react';
import Layout from '../Layouts/Layout';
import { useLanguage } from '../Contexts/LanguageContext';

export default function ApiDoc() {
  const { t } = useLanguage();

  const apiEndpoints = [
    {
      method: 'GET',
      path: '/api/prices',
      description: 'ดึงราคาน้ำมันปัจจุบันของทุกผู้ให้บริการและประเภทน้ำมัน',
      response: 'JSON array of price objects',
    },
    {
      method: 'GET',
      path: '/api/prices/{provider}/{type}',
      description: 'ดึงข้อมูลราคาเฉพาะของเจาะจงตามผู้ให้บริการและประเภทน้ำมัน',
      parameters: 'provider (slug), type (slug)',
    },
    {
      method: 'GET',
      path: '/api/charts/{period}',
      description: 'ดึงข้อมูลราคาย้อนหลังเพื่อแสดงผลกราฟ',
      parameters: 'period (7d, 30d, 365d)',
    },
    {
      method: 'POST',
      path: '/api/calculator',
      description: 'คำนวณปริมาณน้ำมันหรือราคาตามจำนวนที่ระบุ',
      body: 'amount, type, provider_id, type_id',
    },
  ];

  return (
    <Layout>
      <div className="max-w-4xl mx-auto py-12 px-4 md:px-0">
        <h1 className="text-3xl md:text-4xl font-bold font-headline text-slate-900 mb-4 tracking-tight">
          Price Index API
        </h1>
        <p className="text-slate-500 font-body mb-10 leading-relaxed max-w-2xl">
          เรายินดีให้นักพัฒนานำข้อมูลราคาน้ำมันไปใช้งานได้ฟรี เพื่อการสร้างสรรค์เครื่องมือและบริการที่เป็นประโยชน์ต่อผู้ขับขี่ชาวไทย
        </p>
        
        <div className="space-y-12">
          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-6 border-l-4 border-blue-600 pl-4">
              การเชื่อมต่อ (Usage)
            </h2>
            <div className="bg-slate-900 rounded-2xl p-6 text-blue-400 font-mono text-sm overflow-x-auto border border-slate-800 shadow-xl">
              <span className="text-slate-500">// API Base URL</span><br />
              <span className="text-blue-200 font-bold">http://localhost:8000/api/</span>
            </div>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-6 border-l-4 border-blue-600 pl-4">
              API Endpoints
            </h2>
            <div className="space-y-6">
              {apiEndpoints.map((api, index) => (
                <div key={index} className="bg-white rounded-2xl border border-slate-100 p-6 md:p-8 editorial-shadow hover:border-blue-100 transition-colors">
                  <div className="flex items-center gap-3 mb-4">
                    <span className={`px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-widest ${api.method === 'GET' ? 'bg-emerald-50 text-emerald-600' : 'bg-blue-50 text-blue-600'}`}>
                      {api.method}
                    </span>
                    <span className="text-sm md:text-base font-bold text-slate-900 font-mono">
                      {api.path}
                    </span>
                  </div>
                  <p className="text-sm text-slate-600 font-body mb-4">
                    {api.description}
                  </p>
                  {api.parameters && (
                    <div className="text-xs text-slate-400 font-body flex gap-2">
                      <span className="font-bold uppercase tracking-widest">Parameters:</span>
                      <span>{api.parameters}</span>
                    </div>
                  )}
                  {api.body && (
                    <div className="text-xs text-slate-400 font-body flex gap-2">
                      <span className="font-bold uppercase tracking-widest">Body:</span>
                      <span>{api.body}</span>
                    </div>
                  )}
                </div>
              ))}
            </div>
          </section>

          <section>
             <h2 className="text-xl font-bold text-slate-800 font-headline mb-6 border-l-4 border-blue-600 pl-4">
              ข้อจำกัด (Rate Limits)
            </h2>
            <p className="text-slate-600 font-body text-sm leading-relaxed mb-4">
              เราจำกัดการเรียกใช้งาน API อยู่ที่ **100 requests per minute ต่อหนึ่ง IP address** เพื่อความเสถียรของระบบ หากต้องการการเชื่อมต่อแบบพิเศษ โปรดติดต่อฝ่ายสนับสนุน
            </p>
            <div className="bg-amber-50 border border-amber-100 rounded-xl p-4 flex gap-3">
              <span className="material-symbols-outlined text-amber-600">info</span>
              <p className="text-xs text-amber-800 font-body italic italic-tight">
                ข้อมูล API นี้เป็นข้อมูลจำลองเพื่อการสาธิต ระบบอาจมีการเปลี่ยนแปลงโครงสร้างในอนาคต
              </p>
            </div>
          </section>
        </div>
      </div>
    </Layout>
  );
}
