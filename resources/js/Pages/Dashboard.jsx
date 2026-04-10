import React, { useState, useEffect } from 'react';
import Layout from '../Layouts/Layout';
import { useLanguage } from '../Contexts/LanguageContext';

export default function Dashboard({ prices: propPrices = [], yesterdayPrices = [] }) {
  const [prices, setPrices] = useState(propPrices);
  const [news, setNews] = useState([]);
  const { t, locale } = useLanguage();

  useEffect(() => {
    // Fetch prices only if not provided as initial props
    if (prices.length === 0) {
      fetch('/api/prices')
        .then(r => r.json())
        .then(data => setPrices(data))
        .catch(err => console.error('Failed to fetch prices:', err));
    }

    fetch('/api/market-news')
      .then(r => r.json())
      .then(data => setNews(data))
      .catch(err => console.error(err));
  }, []);

  const getTrendData = (p) => {
    if (p.status === 'STABLE') {
      return { label: t('stable'), color: 'text-slate-400', icon: 'horizontal_rule', val: null };
    }
    
    const isUp = p.status === 'UP';
    return {
      label: isUp ? t('adjusted_up') : t('adjusted_down'),
      color: isUp ? 'text-red-500' : 'text-emerald-500',
      icon: isUp ? 'trending_up' : 'trending_down',
      val: p.change !== null ? (isUp ? `+${p.change.toFixed(2)}` : p.change.toFixed(2)) : null
    };
  };

  const providerConfigs = {
    'PTT':      { logo: '/images/logos/ptt.svg', benchmark: true },
    'Bangchak': { logo: '/images/logos/bangchak.svg' },
    'Shell':    { logo: '/images/logos/shell.svg' },
    'Caltex':   { logo: '/images/logos/esso.svg' },
    'IRPC':     { logo: '/images/logos/irpc.svg' },
    'PT':       { logo: '/images/logos/pt.svg' },
    'Susco':    { logo: '/images/logos/susco.svg' },
    'Pure':     { logo: '/images/logos/pure.svg' },
  };

  // Group prices by provider
  const groupedPrices = prices.reduce((acc, p) => {
    if (!acc[p.provider]) acc[p.provider] = [];
    acc[p.provider].push(p);
    return acc;
  }, {});

  // Sort providers to keep PTT first
  const sortedProviders = Object.keys(groupedPrices).sort((a, b) => {
    if (a === 'PTT') return -1;
    if (b === 'PTT') return 1;
    return a.localeCompare(b);
  });

  const handlePrint = () => {
    window.print();
  };

  const handleShare = async () => {
    const pttE20 = prices.find(p => p.provider === 'PTT' && p.type === 'E20');
    const shareData = {
      title: 'ThaiFuel Index - ราคาน้ำมันวันนี้',
      text: pttE20 ? `ราคาน้ำมันวันนี้ ปตท. E20: ${pttE20.price} ฿` : 'เช็กราคาน้ำมันล่าสุดผ่าน ThaiFuel Index',
      url: window.location.href
    };

    if (navigator.share) {
      try {
        await navigator.share(shareData);
      } catch (err) {
        console.log('Share failed', err);
      }
    } else {
      navigator.clipboard.writeText(window.location.href);
      alert('Link copied to clipboard!');
    }
  };

  return (
    <Layout>
      <div className="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 pt-4">
        <div className="space-y-2">
          <div className="flex items-center gap-3 mb-2">
            <span className="material-symbols-outlined text-blue-600 animate-pulse">radar</span>
            <span className="font-headline font-bold text-xs uppercase tracking-[0.2em] text-blue-700 bg-blue-50 px-3 py-1 rounded-full border border-blue-100">{t('daily_fuel_index')}</span>
          </div>
          <h1 className="text-4xl md:text-5xl font-bold font-headline text-slate-900 tracking-tight leading-tight mb-2">
            {t('oil_prices_today')}
          </h1>
          <div className="flex items-center gap-4 text-slate-500 font-body text-sm">
            <div className="flex items-center gap-1.5">
              <span className="material-symbols-outlined text-[18px]">history</span>
              {t('last_updated')}: <span className="font-bold text-slate-700">
                {prices.length > 0 
                  ? new Date(prices[0].effective_date).toLocaleDateString(locale === 'th' ? 'th-TH' : 'en-US')
                  : new Date().toLocaleDateString(locale === 'th' ? 'th-TH' : 'en-US')}
              </span>
            </div>
          </div>
        </div>
        
        <div className="flex items-center gap-3 print:hidden">
          <button 
            onClick={handlePrint}
            className="flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 rounded-2xl font-headline font-bold text-sm text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition-all editorial-shadow"
          >
            <span className="material-symbols-outlined text-[20px]">picture_as_pdf</span>
            {t('pdf_report')}
          </button>
          <button 
            onClick={handleShare}
            className="flex items-center gap-2 px-6 py-3 bg-blue-900 text-white rounded-2xl font-headline font-bold text-sm hover:bg-blue-800 transition-all shadow-lg shadow-blue-900/20"
          >
            <span className="material-symbols-outlined text-[20px]">share</span>
            {t('share_data')}
          </button>
        </div>
      </div>

      {/* Advertisement Section */}
      <div className="w-full mb-12 print:hidden">
        <div className="bg-slate-50 border border-slate-200/50 rounded-3xl p-4 flex flex-col items-center justify-center min-h-[120px] relative overflow-hidden group">
          <div className="absolute top-0 right-0 p-2 opacity-20 group-hover:opacity-100 transition-opacity">
            <span className="text-[8px] font-bold text-slate-400 tracking-widest uppercase">AdSense Ready</span>
          </div>
          <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
            <span className="material-symbols-outlined text-[14px]">info</span>
            {t('advertisement')}
          </div>
          
          {/* AdSense Unit Placeholder */}
          <div className="w-full max-w-4xl h-auto min-h-[90px] flex items-center justify-center border border-dashed border-slate-200 rounded-2xl bg-white/50">
             <div className="text-center">
               <div className="text-sm font-bold text-slate-300 font-headline mb-1">{t('ad_banner_title')}</div>
               <div className="text-[10px] text-slate-400">{t('ad_banner_desc')}</div>
             </div>
          </div>
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
        {/* Price Table Section */}
        <div className="lg:col-span-3 space-y-8">
          {sortedProviders.length === 0 ? (
            <div className="bg-white rounded-3xl border border-slate-100 editorial-shadow p-20 text-center">
              <div className="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600 mx-auto mb-4"></div>
              <p className="text-slate-400 font-body italic">Fetching current oil prices...</p>
            </div>
          ) : (
            sortedProviders.map((providerName) => {
              const providerPrices = groupedPrices[providerName];
              const config = providerConfigs[providerName] || { logo: '/images/logos/default.svg' };
              
              return (
                <div key={providerName} className="bg-white rounded-3xl border border-slate-100 editorial-shadow overflow-hidden">
                  <div className="p-6 md:p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                    <div>
                      <h2 className="text-lg font-bold font-headline text-slate-900 flex items-center gap-3">
                        <div className="w-10 h-10 rounded-xl bg-white border border-slate-100 flex items-center justify-center p-1.5 shadow-sm">
                          <img src={config.logo} className="w-full h-full object-contain" alt={providerName} />
                        </div>
                        {providerName} {providerName === 'PTT' && 'OR'}
                      </h2>
                      {providerName === 'PTT' && <p className="text-[10px] text-blue-600 font-bold uppercase tracking-widest mt-1.5 ml-13">{t('market_benchmark')}</p>}
                    </div>
                    <div className="text-right">
                      <span className="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded uppercase tracking-widest">{t('live_feed')}</span>
                    </div>
                  </div>
                  
                  <div className="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-50">
                    {providerPrices.map((p) => {
                      const trend = getTrendData(p);
                      
                      return (
                        <div key={p.id} className="p-4 md:p-6 flex items-center justify-between hover:bg-slate-50/5 transition-colors group">
                          <div className="flex items-center gap-4">
                            <div className="w-1 h-8 rounded-full bg-slate-100 group-hover:bg-blue-600 transition-colors"></div>
                            <div>
                              <div className="text-sm font-bold text-slate-800 font-headline">{p.type}</div>
                              <div className="flex items-center gap-2">
                                <span className={`text-[10px] font-bold flex items-center gap-0.5 ${trend.color}`}>
                                  <span className="material-symbols-outlined text-[12px]">{trend.icon}</span>
                                  {trend.label} {trend.val && `(${trend.val})`}
                                </span>
                              </div>
                            </div>
                          </div>
                          <div className="text-right flex flex-col items-end">
                            <div className="text-xl md:text-2xl font-bold font-headline text-slate-900 tabular-nums">
                              {parseFloat(p.price).toFixed(2)}
                            </div>
                            <span className="text-[8px] font-bold text-slate-400 uppercase tracking-widest">{t('baht_per_liter')}</span>
                          </div>
                        </div>
                      );
                    })}
                  </div>
                </div>
              );
            })
          )}
        </div>

        {/* Sidebar */}
        <div id="market-analysis" className="lg:col-span-1 space-y-6">
          <div className="bg-white rounded-3xl p-6 border border-slate-100 editorial-shadow">
            <div className="flex items-center gap-3 mb-6">
              <span className="material-symbols-outlined text-blue-600">article</span>
              <h3 className="font-headline font-bold text-slate-900">{t('market_analysis')}</h3>
            </div>
            <div className="space-y-6">
              {news.length === 0 ? (
                <div className="text-xs text-slate-400 italic">Loading market insights...</div>
              ) : (
                news.map((item) => (
                  <a key={item.id} href={item.link} target="_blank" rel="noopener noreferrer" className="block group">
                    {item.image_url && (
                      <div className="w-full h-32 rounded-2xl overflow-hidden mb-3">
                        <img src={item.image_url} alt={item.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                      </div>
                    )}
                    <h4 className="text-sm font-bold text-slate-800 leading-snug group-hover:text-blue-600 transition-colors line-clamp-2">
                      {item.title}
                    </h4>
                    <div className="flex items-center gap-2 mt-2">
                      <span className="text-[10px] font-bold text-blue-600 uppercase tracking-widest">{item.source}</span>
                      <span className="w-1 h-1 rounded-full bg-slate-200"></span>
                      <span className="text-[10px] text-slate-400 font-medium">
                        {new Date(item.published_at).toLocaleDateString(locale === 'th' ? 'th-TH' : 'en-US')}
                      </span>
                    </div>
                  </a>
                ))
              )}
            </div>
          </div>

        </div>
      </div>
    </Layout>
  );
}
