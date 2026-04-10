import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { useLanguage } from '../Contexts/LanguageContext';

export default function Layout({ children }) {
  const { url } = usePage();
  const { locale, toggleLanguage, t } = useLanguage();

  return (
    <div className="bg-surface font-body text-on-surface flex flex-col min-h-screen">
      {/* TopNavBar */}
      <header className="fixed top-0 w-full z-50 bg-white/70 backdrop-blur-xl border-b border-slate-200/50 shadow-sm print:hidden">
        <div className="flex justify-between items-center h-16 px-4 md:px-6 max-w-7xl mx-auto">
          <Link href="/" className="flex items-center gap-3 group">
            <div className="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center border border-blue-100 group-hover:bg-blue-100 transition-colors">
              <img src="/favicon.png" className="w-7 h-7 object-contain" alt="ThaiFuel Index" />
            </div>
            <span className="text-lg md:text-xl font-bold tracking-tighter text-blue-900 font-headline uppercase leading-none">
              ThaiFuel Index
            </span>
          </Link>

          {/* Desktop Nav */}
          <nav className="hidden md:flex items-center space-x-8">
            <Link 
              href="/" 
              className={`font-headline font-medium text-sm tracking-tight transition-colors ${url === '/' ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-slate-500 hover:text-blue-600'}`}
            >
              {t('dashboard')}
            </Link>
            <Link 
              href="/charts" 
              className={`font-headline font-medium text-sm tracking-tight transition-colors ${url.startsWith('/charts') ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-slate-500 hover:text-blue-600'}`}
            >
              {t('trends')}
            </Link>
            <Link 
              href="/calculator" 
              className={`font-headline font-medium text-sm tracking-tight transition-colors ${url.startsWith('/calculator') ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-slate-500 hover:text-blue-600'}`}
            >
              {t('calculator')}
            </Link>
          </nav>

          <div className="flex items-center gap-4">
            <button 
              onClick={toggleLanguage}
              className="flex items-center gap-2 px-3 py-1.5 hover:bg-slate-50 border border-slate-100 rounded-lg transition-all text-blue-900 font-headline font-bold text-xs"
            >
              <span className="material-symbols-outlined text-sm" style={{ fontVariationSettings: "'FILL' 0" }}>language</span>
              {locale === 'th' ? 'EN' : 'TH'}
            </button>
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main className="flex-grow pt-24 pb-32 md:pb-12 px-4 md:px-6 max-w-7xl mx-auto w-full">
        {children}
      </main>

      {/* Footer (Desktop Only) */}
      <footer className="hidden md:block w-full py-12 px-6 mt-auto bg-slate-50 border-t border-slate-200/50 print:hidden">
        <div className="max-w-7xl mx-auto space-y-8">
          <div className="bg-slate-200 h-px w-full"></div>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div className="space-y-4">
              <div className="flex items-center gap-2 mb-4">
                <div className="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center border border-blue-100">
                  <img src="/favicon.png" className="w-5 h-5 object-contain" alt="ThaiFuel Index" />
                </div>
                <div className="text-sm font-bold text-blue-900 uppercase tracking-widest leading-none">ThaiFuel Index</div>
              </div>
              <p className="text-xs text-slate-500 font-medium leading-relaxed">
                {t('tagline')}
              </p>
            </div>
            <div className="space-y-4">
              <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{t('resources')}</div>
              <ul className="space-y-2">
                <li><Link href="/#market-analysis" className="text-xs text-slate-500 hover:text-slate-900 transition-all underline-offset-4 decoration-blue-500/30 hover:underline">{t('market_news')}</Link></li>
                <li><Link href="/api-docs" className="text-xs text-slate-500 hover:text-slate-900 transition-all underline-offset-4 decoration-blue-500/30 hover:underline">{t('price_api')}</Link></li>
              </ul>
            </div>
            <div className="space-y-4">
              <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{t('legal')}</div>
              <ul className="space-y-2">
                <li><Link href="/privacy" className="text-xs text-slate-500 hover:text-slate-900 transition-all underline-offset-4 decoration-blue-500/30 hover:underline">{t('privacy_policy')}</Link></li>
                <li><Link href="/terms" className="text-xs text-slate-500 hover:text-slate-900 transition-all underline-offset-4 decoration-blue-500/30 hover:underline">{t('terms_of_use')}</Link></li>
              </ul>
            </div>
          </div>
          <div className="pt-8 text-[10px] text-slate-400 uppercase tracking-[0.2em]">
             {t('copyright')}
          </div>
        </div>
      </footer>

      {/* Mobile Bottom Navigation Shell */}
      <nav className="md:hidden fixed bottom-6 left-6 right-6 h-16 glass-nav bg-white/70 rounded-full shadow-2xl flex items-center justify-around px-4 z-50 print:hidden">
        <Link href="/" className={`flex flex-col items-center gap-1 ${url === '/' ? 'text-primary' : 'text-secondary opacity-70'}`}>
          <span className="material-symbols-outlined" style={url === '/' ? { fontVariationSettings: "'FILL' 1" } : {}}>dashboard</span>
          <span className="text-[10px] font-bold uppercase tracking-tighter">{t('dashboard')}</span>
        </Link>
        <Link href="/charts" className={`flex flex-col items-center gap-1 ${url.startsWith('/charts') ? 'text-primary' : 'text-secondary opacity-70'}`}>
          <span className="material-symbols-outlined" style={url.startsWith('/charts') ? { fontVariationSettings: "'FILL' 1" } : {}}>analytics</span>
          <span className="text-[10px] font-bold uppercase tracking-tighter">{t('trends')}</span>
        </Link>
        <Link href="/calculator" className={`flex flex-col items-center gap-1 ${url.startsWith('/calculator') ? 'text-primary' : 'text-secondary opacity-70'}`}>
          <span className="material-symbols-outlined" style={url.startsWith('/calculator') ? { fontVariationSettings: "'FILL' 1" } : {}}>calculate</span>
          <span className="text-[10px] font-bold uppercase tracking-tighter">{t('calculator')}</span>
        </Link>
        <button onClick={toggleLanguage} className="flex flex-col items-center gap-1 text-secondary opacity-70">
          <span className="material-symbols-outlined">language</span>
          <span className="text-[10px] font-bold uppercase tracking-tighter">{locale === 'th' ? 'EN' : 'TH'}</span>
        </button>
      </nav>
    </div>
  );
}

