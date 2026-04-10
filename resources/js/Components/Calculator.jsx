import React, { useState, useEffect } from 'react';

export default function Calculator() {
  const [amount, setAmount] = useState('');
  const [inputType, setInputType] = useState('baht');
  const [providers, setProviders] = useState([]);
  const [oilTypes, setOilTypes] = useState([]);
  const [selectedProvider, setSelectedProvider] = useState('');
  const [selectedType, setSelectedType] = useState('');
  const [result, setResult] = useState(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  // Fetch providers and oil types on mount
  useEffect(() => {
    const fetchData = async () => {
      try {
        const pricesResponse = await fetch('/api/prices');
        if (!pricesResponse.ok) throw new Error('Failed to fetch prices');
        const prices = await pricesResponse.json();

        // Extract unique providers and types
        const uniqueProviders = [...new Set(prices.map((p) => p.provider))];
        const uniqueTypes = [...new Set(prices.map((p) => p.type))];

        setProviders(uniqueProviders);
        setOilTypes(uniqueTypes);

        if (uniqueProviders.length > 0) setSelectedProvider(uniqueProviders[0]);
        if (uniqueTypes.length > 0) setSelectedType(uniqueTypes[0]);
      } catch (err) {
        setError(err.message);
      }
    };

    fetchData();
  }, []);

  const handleCalculate = async () => {
    if (!amount || !selectedProvider || !selectedType) {
      setError('Please fill in all fields');
      return;
    }

    try {
      setLoading(true);
      setError(null);

      // Get provider and type IDs from prices
      const pricesResponse = await fetch('/api/prices');
      const prices = await pricesResponse.json();
      const selectedPrice = prices.find(
        (p) => p.provider === selectedProvider && p.type === selectedType
      );

      if (!selectedPrice) {
        setError('Price not found for selected provider and type');
        return;
      }

      const response = await fetch('/api/calculator', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || '',
        },
        body: JSON.stringify({
          amount: parseFloat(amount),
          type: inputType,
          provider_id: selectedPrice.provider_id,
          type_id: selectedPrice.type_id,
        }),
      });

      if (!response.ok) throw new Error('Calculation failed');
      const data = await response.json();
      setResult(data);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="bg-white rounded-lg shadow p-8 max-w-md mx-auto">
      <h2 className="text-2xl font-bold text-gray-900 mb-6">Fuel Calculator</h2>

      {error && (
        <div className="mb-4 p-3 bg-red-50 border border-red-200 rounded text-red-700 text-sm">
          {error}
        </div>
      )}

      {/* Input Type Selector */}
      <div className="mb-6">
        <label className="block text-sm font-medium text-gray-700 mb-2">Calculate by:</label>
        <div className="flex gap-4">
          {[
            { value: 'baht', label: 'Baht' },
            { value: 'liters', label: 'Liters' },
          ].map((option) => (
            <label key={option.value} className="flex items-center">
              <input
                type="radio"
                value={option.value}
                checked={inputType === option.value}
                onChange={(e) => setInputType(e.target.value)}
                className="mr-2"
              />
              <span className="text-gray-700">{option.label}</span>
            </label>
          ))}
        </div>
      </div>

      {/* Amount Input */}
      <div className="mb-6">
        <label className="block text-sm font-medium text-gray-700 mb-2">
          {inputType === 'baht' ? 'Amount (Baht)' : 'Amount (Liters)'}
        </label>
        <input
          type="number"
          value={amount}
          onChange={(e) => setAmount(e.target.value)}
          placeholder="Enter amount"
          className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        />
      </div>

      {/* Provider Selector */}
      <div className="mb-6">
        <label className="block text-sm font-medium text-gray-700 mb-2">Provider:</label>
        <select
          value={selectedProvider}
          onChange={(e) => setSelectedProvider(e.target.value)}
          className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >
          {providers.map((provider) => (
            <option key={provider} value={provider}>
              {provider}
            </option>
          ))}
        </select>
      </div>

      {/* Oil Type Selector */}
      <div className="mb-6">
        <label className="block text-sm font-medium text-gray-700 mb-2">Oil Type:</label>
        <select
          value={selectedType}
          onChange={(e) => setSelectedType(e.target.value)}
          className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >
          {oilTypes.map((type) => (
            <option key={type} value={type}>
              {type}
            </option>
          ))}
        </select>
      </div>

      {/* Calculate Button */}
      <button
        onClick={handleCalculate}
        disabled={loading}
        className="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 disabled:bg-gray-400 transition-colors"
      >
        {loading ? 'Calculating...' : 'Calculate'}
      </button>

      {/* Result */}
      {result && (
        <div className="mt-8 p-6 bg-blue-50 rounded-lg border border-blue-200">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">Result:</h3>
          <div className="space-y-3">
            <div className="flex justify-between">
              <span className="text-gray-700">Baht:</span>
              <span className="text-2xl font-bold text-blue-600">฿{result.baht.toFixed(2)}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-gray-700">Liters:</span>
              <span className="text-2xl font-bold text-blue-600">{result.liters.toFixed(2)} L</span>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
