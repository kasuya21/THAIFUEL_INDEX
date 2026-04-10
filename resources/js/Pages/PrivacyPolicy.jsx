import React from 'react';
import Layout from '../Layouts/Layout';
import { useLanguage } from '../Contexts/LanguageContext';

export default function PrivacyPolicy() {
  const { t } = useLanguage();

  return (
    <Layout>
      <div className="max-w-4xl mx-auto py-12 px-4 md:px-0">
        <h1 className="text-3xl md:text-4xl font-bold font-headline text-slate-900 mb-8 border-b border-slate-100 pb-4">
          นโยบายความเป็นส่วนตัว (Privacy Policy)
        </h1>
        
        <div className="prose prose-slate max-w-none space-y-8 text-slate-600 font-body leading-relaxed">
          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">1. บทนำ</h2>
            <p>
              ThaiFuel Index ("เรา", "เว็บไซต์ของเรา") ให้ความสำคัญกับความเป็นส่วนตัวของผู้ใช้งานเป็นอันดับแรก นโยบายความเป็นส่วนตัวนี้อธิบายถึงวิธีที่เราเก็บรวบรวม ใช้ และป้องกันข้อมูลของคุณเมื่อคุณเข้าเยี่ยมชมเว็บไซต์ของเรา
            </p>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">2. การเก็บรวบรวมข้อมูล</h2>
            <p>
              เราอาจเก็บรวบรวมข้อมูลบางประการโดยอัตโนมัติเมื่อคุณเข้าใช้งานเว็บไซต์ ได้แก่:
            </p>
            <ul className="list-disc ml-6 mt-2 space-y-2">
              <li><strong>ไฟล์บันทึก (Log Files):</strong> ข้อมูลเช่น ที่อยู่ IP, ประเภทเบราว์เซอร์, ผู้ให้บริการอินเทอร์เน็ต (ISP), วันที่/เวลา และหน้าที่มีการอ้างอิง</li>
              <li><strong>คุกกี้ (Cookies):</strong> เราใช้คุกกี้เพื่อจัดเก็บข้อมูลเกี่ยวกับความชอบของผู้เยี่ยมชมและบันทึกข้อมูลเฉพาะของผู้ใช้ในหน้าที่เข้าถึงหรือเยี่ยมชม</li>
            </ul>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">3. Google AdSense และคุกกี้ DoubleClick</h2>
            <p>
              Google ในฐานะผู้ให้บริการบุคคลที่สาม ใช้คุกกี้เพื่อแสดงโฆษณาบนเว็บไซต์ของเรา:
            </p>
            <ul className="list-disc ml-6 mt-2 space-y-2">
              <li>การใช้คุกกี้โฆษณาของ Google ช่วยให้ Google และพาร์ทเนอร์สามารถแสดงโฆษณาให้แก่ผู้ใช้ตามการเยี่ยมชมเว็บไซต์ของเราและ/หรือเว็บไซต์อื่นๆ บนอินเทอร์เน็ต</li>
              <li>ผู้ใช้สามารถเลือกไม่รับการโฆษณาที่ปรับตามโปรไฟล์เฉพาะบุคคลได้โดยไปที่ <a href="https://www.google.com/settings/ads" className="text-blue-600 hover:underline" target="_blank" rel="noopener noreferrer">การตั้งค่าโฆษณาของ Google</a></li>
            </ul>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">4. การคุ้มครองข้อมูลส่วนบุคคล (PDPA)</h2>
            <p>
              เพื่อให้สอดคล้องกับพระราชบัญญัติคุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562 (PDPA) คุณมีสิทธิดังนี้:
            </p>
            <ul className="list-disc ml-6 mt-2 space-y-2">
              <li>สิทธิในการเข้าถึงข้อมูลส่วนบุคคลที่เราเก็บรวบรวม</li>
              <li>สิทธิในการขอให้แก้ไขข้อมูลให้ถูกต้อง</li>
              <li>สิทธิในการขอให้ลบหรือระงับการใช้ข้อมูล</li>
              <li>สิทธิในการถอนความยินยอมในการเก็บรวบรวมข้อมูล</li>
            </ul>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">5. การเปลี่ยนแปลงนโยบาย</h2>
            <p>
              เราอาจปรับปรุงนโยบายความเป็นส่วนนี้เป็นครั้งคราวเพื่อให้สอดคล้องกับการเปลี่ยนแปลงทางกฎหมายหรือการบริการของเรา เราขอแนะนำให้คุณตรวจสอบหน้านี้อย่างสม่ำเสมอ
            </p>
          </section>

          <section className="bg-slate-50 p-6 rounded-2xl border border-slate-100 mt-12">
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">6. ติดต่อเรา</h2>
            <p className="mb-2">หากคุณมีคำถามหรือข้อสงสัยเกี่ยวกับนโยบายความเป็นส่วนตัวนี้ สามารถติดต่อเราได้ที่:</p>
            <p className="font-bold text-blue-900">Email: thunva2004@gmail.com</p>
            <p className="text-xs text-slate-400 mt-4">ปรับปรุงล่าสุดเมื่อ: 30 มีนาคม 2569</p>
          </section>
        </div>
      </div>
    </Layout>
  );
}
