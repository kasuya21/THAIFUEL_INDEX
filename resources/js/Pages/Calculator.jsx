import React, { useState, useEffect } from 'react';
import Layout from '../Layouts/Layout';
import { useLanguage } from '../Contexts/LanguageContext';

const providerConfig = {
  'PTT':      { logo: '/images/logos/ptt.svg', color: 'text-blue-600', border: 'border-blue-100' },
  'Bangchak': { logo: '/images/logos/bangchak.svg', color: 'text-emerald-600', border: 'border-emerald-100' },
  'Shell':    { logo: '/images/logos/shell.svg', color: 'text-red-600', border: 'border-red-100' },
  'Caltex':   { logo: '/images/logos/esso.svg', color: 'text-red-700', border: 'border-red-200' },
  'IRPC':     { logo: '/images/logos/irpc.svg', color: 'text-blue-800', border: 'border-blue-200' },
  'PT':       { logo: '/images/logos/pt.svg', color: 'text-emerald-700', border: 'border-emerald-200' },
  'Susco':    { logo: '/images/logos/susco.svg', color: 'text-amber-600', border: 'border-amber-100' },
  'Pure':     { logo: '/images/logos/pure.svg', color: 'text-blue-500', border: 'border-blue-100' },
};

const OIL_TYPE_ORDER = ['Gasohol 95', 'Gasohol 95 Premium', 'Benzine 95', 'Gasohol 91', 'E20', 'E85', 'Diesel B7', 'Diesel B7 Premium'];

export default function Calculator() {
  const [prices, setPrices] = useState([]);
  const [loading, setLoading] = useState(true);
  const [selectedProvider, setSelectedProvider] = useState('PTT');
  const [selectedType, setSelectedType] = useState('Gasohol 95');
  const [calcMode, setCalcMode] = useState('baht');
  const [inputValue, setInputValue] = useState('');
  const { t, locale } = useLanguage();

  useEffect(() => {
    fetch('/api/prices')
      .then(r => r.json())
      .then(data => { setPrices(data); setLoading(false); })
      .catch(() => setLoading(false));
  }, []);

  const providers = [...new Set(prices.map(p => p.provider))];
  const types = OIL_TYPE_ORDER.filter(t => prices.some(p => p.type === t && p.provider === selectedProvider));

  const currentEntry = prices.find(p => p.provider === selectedProvider && p.type === selectedType);
  const currentPrice = currentEntry ? parseFloat(currentEntry.price) : 0;

  const val = parseFloat(inputValue) || 0;
  const resultLiters = calcMode === 'baht' && currentPrice > 0 ? val / currentPrice : (calcMode === 'liter' ? val : 0);
  const resultBaht = calcMode === 'liter' && currentPrice > 0 ? val * currentPrice : (calcMode === 'baht' ? val : 0);

  const pConf = providerConfig[selectedProvider] || {};

  return (
    <Layout>
      <div className="mb-8 pt-4">
        <div className="flex items-center gap-3 mb-3">
          <span className="material-symbols-outlined text-emerald-600">calculate</span>
          <span className="font-headline font-bold text-xs uppercase tracking-[0.2em] text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100">Smart Fuel Tool</span>
        </div>
        <h1 className="text-4xl font-bold font-headline text-slate-900 tracking-tight leading-tight mb-2">
          {t('gas_price_calculator')}
        </h1>
        <p className="text-slate-500 font-body text-sm">
          {t('calculator_desc')}
        </p>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        {/* Input Card */}
        <div className="bg-white rounded-3xl border border-slate-100 editorial-shadow p-6 md:p-8 space-y-8">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <label className="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">{t('select_provider')}</label>
              <div className="grid grid-cols-4 gap-2">
                {providers.map((p) => (
                  <button
                    key={p}
                    onClick={() => { setSelectedProvider(p); setSelectedType('Gasohol 95'); }}
                    className={`aspect-square rounded-2xl border flex items-center justify-center p-2 transition-all ${
                      selectedProvider === p 
                        ? 'border-blue-600 bg-blue-50 shadow-sm shadow-blue-100' 
                        : 'border-slate-100 bg-slate-50 hover:bg-slate-100'
                    }`}
                  >
                    <img src={providerConfig[p]?.logo} alt={p} className="w-full h-full object-contain mix-blend-multiply" />
                  </button>
                ))}
              </div>
            </div>

            <div className="space-y-2">
              <label className="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">{t('select_fuel_type')}</label>
              <select
                value={selectedType}
                onChange={(e) => setSelectedType(e.target.value)}
                className="w-full h-12 bg-slate-50 border-slate-100 rounded-2xl px-4 font-headline font-bold text-slate-700 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all outline-none appearance-none"
              >
                {types.map((t) => (
                  <option key={t} value={t}>{t}</option>
                ))}
              </select>
            </div>
          </div>

          <div className="space-y-6">
            <div className="flex bg-slate-100 p-1.5 rounded-2xl border border-slate-100">
              <button 
                onClick={() => setCalcMode('baht')}
                className={`flex-1 py-3 rounded-xl font-headline font-bold text-sm transition-all ${calcMode === 'baht' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500'}`}
              >
                {t('enter_amount')}
              </button>
              <button 
                onClick={() => setCalcMode('liter')}
                className={`flex-1 py-3 rounded-xl font-headline font-bold text-sm transition-all ${calcMode === 'liter' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500'}`}
              >
                {t('enter_liters')}
              </button>
            </div>

            <div className="relative group">
              <input
                type="number"
                placeholder="0.00"
                value={inputValue}
                onChange={(e) => setInputValue(e.target.value)}
                className="w-full h-20 text-4xl font-bold font-headline bg-slate-50 border-2 border-slate-100 rounded-3xl px-6 py-4 focus:bg-white focus:border-blue-500 transition-all outline-none tabular-nums placeholder:text-slate-200"
              />
              <div className="absolute right-6 top-1/2 -translate-y-1/2 font-headline font-bold text-slate-300 text-xl uppercase tracking-widest pointer-events-none">
                {calcMode === 'baht' ? t('baht_short') : t('liters_short')}
              </div>
            </div>
          </div>
        </div>

        {/* Result Card */}
        <div className={`rounded-3xl border-2 p-8 md:p-10 transition-all duration-500 relative overflow-hidden flex flex-col justify-center min-h-[400px] ${
          inputValue ? `${pConf.border || 'border-slate-100'} bg-white editorial-shadow` : 'border-dashed border-slate-200 bg-slate-50/50'
        }`}>
          {!inputValue ? (
            <div className="text-center space-y-4 py-12">
              <div className="w-20 h-20 bg-white rounded-full border border-slate-100 flex items-center justify-center mx-auto shadow-sm">
                <span className="material-symbols-outlined text-3xl text-slate-300">calculate</span>
              </div>
              <div>
                <h3 className="font-headline font-bold text-slate-400">{t('calc_result')}</h3>
                <p className="text-xs text-slate-300 mt-1 uppercase tracking-widest font-bold">Waiting for input...</p>
              </div>
            </div>
          ) : (
            <>
              {/* Background Decoration */}
              <div className="absolute -top-24 -right-24 w-64 h-64 bg-slate-50 rounded-full blur-3xl -z-10"></div>
              
              <div className="text-center space-y-8 relative z-10">
                <div className="flex flex-col items-center gap-4">
                  <div className="w-16 h-16 rounded-2xl bg-white border border-slate-100 shadow-sm flex items-center justify-center p-3">
                    <img src={pConf.logo} className="w-full h-full object-contain mix-blend-multiply" />
                  </div>
                  <div>
                    <div className="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em] mb-1">{selectedProvider} Market Price</div>
                    <div className="text-sm font-bold text-slate-500 font-headline">{selectedType}</div>
                  </div>
                </div>

                <div className="py-8 border-y border-slate-50">
                  <div className="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">
                    {calcMode === 'baht' ? t('estimate_liters') : t('estimate_baht')}
                  </div>
                  <div className={`text-7xl font-bold font-headline tabular-nums tracking-tighter ${pConf.color || 'text-slate-900'}`}>
                    {calcMode === 'baht' ? resultLiters.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : resultBaht.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}
                  </div>
                  <div className="text-xl font-bold text-slate-300 mt-2 uppercase tracking-[0.2em] font-headline">
                    {calcMode === 'baht' ? t('liters_short') : t('baht_short')}
                  </div>
                </div>

                <div className="flex items-center justify-center gap-2 text-slate-400 text-xs font-medium">
                  <span className="material-symbols-outlined text-[16px]">info</span>
                  * อ้างอิงราคาขายปลีก ณ วันที่ {new Date().toLocaleDateString(locale === 'th' ? 'th-TH' : 'en-US')}
                </div>
              </div>
            </>
          )}
          
          {loading && (
            <div className="absolute inset-0 bg-white/60 backdrop-blur-[2px] z-50 flex items-center justify-center">
              <div className="w-12 h-12 border-4 border-blue-600/20 border-t-blue-600 rounded-full animate-spin"></div>
            </div>
          )}
        </div>
      </div>
    </Layout>
  );
}
