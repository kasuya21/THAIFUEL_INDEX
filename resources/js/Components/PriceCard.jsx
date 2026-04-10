import React from 'react';

export default function PriceCard({ provider, type, price, change, status }) {
  const getStatusColor = () => {
    switch (status) {
      case 'UP':
        return 'text-red-600 bg-red-50';
      case 'DOWN':
        return 'text-green-600 bg-green-50';
      case 'STABLE':
        return 'text-gray-600 bg-gray-50';
      default:
        return 'text-gray-600 bg-gray-50';
    }
  };

  const getStatusLabel = () => {
    switch (status) {
      case 'UP':
        return '↑ UP';
      case 'DOWN':
        return '↓ DOWN';
      case 'STABLE':
        return '→ STABLE';
      default:
        return 'INITIAL';
    }
  };

  return (
    <div className="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
      <div className="flex justify-between items-start mb-4">
        <div>
          <h3 className="text-lg font-semibold text-gray-900">{provider}</h3>
          <p className="text-sm text-gray-600">{type}</p>
        </div>
        <span className={`px-3 py-1 rounded-full text-sm font-semibold ${getStatusColor()}`}>
          {getStatusLabel()}
        </span>
      </div>
      
      <div className="mb-4">
        <p className="text-3xl font-bold text-gray-900">
          ฿{price.toFixed(2)}
        </p>
        {change !== null && (
          <p className={`text-sm font-medium ${status === 'UP' ? 'text-red-600' : status === 'DOWN' ? 'text-green-600' : 'text-gray-600'}`}>
            {change > 0 ? '+' : ''}{change.toFixed(2)} Baht
          </p>
        )}
      </div>
    </div>
  );
}
