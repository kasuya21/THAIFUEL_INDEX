import React, { useState, useEffect } from 'react';
import Layout from '../Layouts/Layout';
import PriceChart from '../Components/PriceChart';
import { useLanguage } from '../Contexts/LanguageContext';

const providerConfig = {
  'PTT':      { logo: '/images/logos/ptt.svg' },
  'Bangchak': { logo: '/images/logos/bangchak.svg' },
  'Shell':    { logo: '/images/logos/shell.svg' },
  'Caltex':   { logo: '/images/logos/esso.svg' },
  'IRPC':     { logo: '/images/logos/irpc.svg' },
  'PT':       { logo: '/images/logos/pt.svg' },
  'Susco':    { logo: '/images/logos/susco.svg' },
  'Pure':     { logo: '/images/logos/pure.svg' },
};

const CHART_COLORS = {
  'Gasohol 95':         '#0052cc',
  'Gasohol 91':         '#10b981',
  'E20':                '#f59e0b',
  'Diesel B7':          '#7c3aed',
};

export default function Charts() {
  const [period, setPeriod] = useState('7d');
  const [news, setNews] = useState([]);
  const { t, locale } = useLanguage();

  useEffect(() => {
    fetch('/api/market-news')
      .then(r => r.json())
      .then(data => setNews(data))
      .catch(err => console.error(err));
  }, []);

  return (
    <Layout>
      <div className="mb-8 pt-4">
        <div className="flex items-center gap-3 mb-3">
          <span className="material-symbols-outlined text-blue-600">query_stats</span>
          <span className="font-headline font-bold text-xs uppercase tracking-[0.2em] text-blue-700 bg-blue-50 px-3 py-1 rounded-full border border-blue-100">{t('daily_fuel_index')}</span>
        </div>
        <h1 className="text-4xl font-bold font-headline text-slate-900 tracking-tight leading-tight mb-2">
          {t('price_trends')}
        </h1>
        <p className="text-slate-500 font-body text-sm">
          {t('price_trends_desc')}
        </p>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div className="lg:col-span-3 space-y-6">
          {/* Chart Card */}
          <div className="bg-white rounded-3xl border border-slate-100 editorial-shadow p-6 md:p-8">
            <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
              <div>
                <h2 className="text-lg font-bold font-headline text-slate-900 mb-1">{t('viewing_gas_prices')}</h2>
                <div className="flex items-center gap-2 text-xs text-slate-400">
                  <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                  LIVE MARKET DATA
                </div>
              </div>
              
              <div className="flex bg-slate-50 p-1.5 rounded-2xl border border-slate-100 w-full md:w-auto">
                {[
                  { id: '7d', label: t('period_7d') },
                  { id: '30d', label: t('period_30d') },
                  { id: '365d', label: t('period_365d') }
                ].map((item) => (
                  <button
                    key={item.id}
                    onClick={() => setPeriod(item.id)}
                    className={`flex-1 md:flex-none px-5 py-2 rounded-xl font-headline font-bold text-xs transition-all ${
                      period === item.id 
                        ? 'bg-white text-blue-700 shadow-sm ring-1 ring-slate-200' 
                        : 'text-slate-500 hover:text-slate-700'
                    }`}
                  >
                    {item.label}
                  </button>
                ))}
              </div>
            </div>

            <div className="h-[450px] w-full chart-gradient-bg rounded-2xl pt-4">
              <PriceChart period={period} />
            </div>

            {/* Decorative Legend */}
            <div className="mt-8 pt-8 border-t border-slate-50 grid grid-cols-2 md:grid-cols-4 gap-4">
              {Object.entries(CHART_COLORS).map(([label, color]) => (
                <div key={label} className="flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-50/50 border border-slate-100/50">
                  <div className="w-3 h-3 rounded-full" style={{ backgroundColor: color }}></div>
                  <span className="text-xs font-bold text-slate-600 font-headline">{label}</span>
                </div>
              ))}
            </div>
          </div>
        </div>

        <div className="col-span-1 space-y-6">
          <div className="bg-white rounded-2xl p-6 border border-slate-100 editorial-shadow">
            <h3 className="font-headline font-bold text-slate-700 text-xs uppercase tracking-widest mb-6">{t('all_providers')}</h3>
            <div className="space-y-4">
              {Object.entries(providerConfig).map(([name, cfg]) => (
                <div key={name} className="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer group">
                  <div className="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center p-1.5 group-hover:border-blue-200 transition-colors">
                    <img src={cfg.logo} alt={name} className="w-full h-full object-contain mix-blend-multiply" />
                  </div>
                  <span className="text-sm font-bold text-slate-600 group-hover:text-blue-900 transition-colors font-headline">{name}</span>
                </div>
              ))}
            </div>
          </div>

          <div className="bg-slate-900 rounded-2xl p-6 text-white editorial-shadow group overflow-hidden relative">
            <div className="absolute top-0 right-0 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-colors"></div>
            <div className="flex items-center gap-2 mb-4 relative z-10">
              <span className="material-symbols-outlined text-blue-400">article</span>
              <h3 className="font-headline font-bold tracking-widest text-xs uppercase text-slate-300">{t('market_analysis')}</h3>
            </div>
            <div className="space-y-4 relative z-10">
              {news.slice(0, 2).map((item) => (
                <a key={item.id} href={item.link} target="_blank" rel="noopener noreferrer" className="block p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-colors">
                  <h4 className="text-xs font-bold text-white line-clamp-2 leading-snug">{item.title}</h4>
                  <div className="text-[9px] text-slate-500 mt-2 flex justify-between uppercase">
                    <span>{item.source}</span>
                    <span>{new Date(item.published_at).toLocaleDateString(locale === 'th' ? 'th-TH' : 'en-US')}</span>
                  </div>
                </a>
              ))}
            </div>
          </div>
        </div>
      </div>
    </Layout>
  );
}
