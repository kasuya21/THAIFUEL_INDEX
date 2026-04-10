import React from 'react';
import Layout from '../Layouts/Layout';
import { useLanguage } from '../Contexts/LanguageContext';

export default function TermsOfUse() {
  const { t } = useLanguage();

  return (
    <Layout>
      <div className="max-w-4xl mx-auto py-12 px-4 md:px-0">
        <h1 className="text-3xl md:text-4xl font-bold font-headline text-slate-900 mb-8 border-b border-slate-100 pb-4">
          เงื่อนไขการใช้งาน (Terms of Use)
        </h1>
        
        <div className="prose prose-slate max-w-none space-y-8 text-slate-600 font-body leading-relaxed">
          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">1. การยอมรับข้อตกลง</h2>
            <p>
              การเข้าถึงและการใช้งานเว็บไซต์ ThaiFuel Index ถือว่าคุณได้ยอมรับและตกลงที่จะปฏิบัติตามเงื่อนไขและข้อกำหนดเหล่านี้ หากคุณไม่เห็นด้วยกับส่วนใดส่วนหนึ่งของเงื่อนไขนี้ โปรดระงับการใช้งานเว็บไซต์ของเรา
            </p>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">2. ข้อจำกัดความรับผิดชอบ (Disclaimer)</h2>
            <p>
              ข้อมูลราคาน้ำมันที่แสดงบนเว็บไซต์นี้มีวัตถุประสงค์เพื่อการให้ข้อมูลและความสะดวกเท่านั้น:
            </p>
            <ul className="list-disc ml-6 mt-2 space-y-2">
              <li>เราพยายามอย่างเต็มที่เพื่อให้ข้อมูลมีความแม่นยำและเป็นปัจจุบัน แต่ไม่รับประกันความถูกต้องสมบูรณ์ 100% ของราคาน้ำมัน</li>
              <li>ราคาน้ำมันอาจมีการเปลี่ยนแปลงโดยไม่ต้องแจ้งให้ทราบล่วงหน้าตามสถานีบริการแต่ละแห่ง</li>
              <li>เราจะไม่รับผิดชอบต่อความสูญเสียหรือความเสียหายใดๆ ที่เกิดจากการตัดสินใจโดยอ้างอิงข้อมูลจากเว็บไซต์นี้</li>
            </ul>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">3. ทรัพย์สินทางปัญญา</h2>
            <p>
              เนื้อหา ข้อความ กราฟิก และโลโก้บนเว็บไซต์นี้เป็นทรัพย์สินของ ThaiFuel Index หรือผู้ได้รับอนุญาต ห้ามมิให้คัดลอก ดัดแปลง หรือนำไปใช้ในเชิงพาณิชย์โดยไม่ได้รับอนุญาตเป็นลายลักษณ์อักษร
            </p>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">4. การใช้งานที่เหมาะสม</h2>
            <p>
              ผู้ใช้ต้องไม่กระทำการใดๆ ที่อาจสร้างความเสียหายแก่ระบบเซิร์ฟเวอร์ หรือรบกวนการใช้งานของผู้อื่น รวมถึงห้ามดึงข้อมูล (Scraping) โดยไม่ได้รับอนุญาตผ่าน API ที่เรากำหนดไว้
            </p>
          </section>

          <section>
            <h2 className="text-xl font-bold text-slate-800 font-headline mb-4">5. การเปลี่ยนแปลงเงื่อนไข</h2>
            <p>
              เราขอสงวนสิทธิ์ในการแก้ไขหรือเปลี่ยนแปลงเงื่อนไขการใช้งานนี้ได้ตลอดเวลา โดยจะแจ้งให้ทราบผ่านหน้าเว็บไซต์นี้ การที่คุณใช้งานเว็บไซต์ต่อไปหลังจากมีการเปลี่ยนแปลง ถือว่าคุณยอมรับเงื่อนไขใหม่นั้น
            </p>
          </section>

          <section className="bg-blue-50 p-6 rounded-2xl border border-blue-100 mt-12">
            <h2 className="text-xl font-bold text-blue-900 font-headline mb-4">ติดต่อเรา</h2>
            <p>หากคุณมีคำถามเกี่ยวกับเงื่อนไขการใช้งาน โปรดติดต่อเราได้ที่:</p>
            <p className="font-bold text-blue-900 mt-2">Email: thunva2004@gmail.com</p>
            <p className="text-xs text-slate-400 mt-4">ปรับปรุงล่าสุดเมื่อ: 30 มีนาคม 2569</p>
          </section>
        </div>
      </div>
    </Layout>
  );
}
