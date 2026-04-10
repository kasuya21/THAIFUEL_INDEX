import React, { useState, useEffect } from 'react';
import {
  LineChart,
  Line,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  Legend,
  ResponsiveContainer,
} from 'recharts';

const OIL_TYPES = ['Gasohol 95', 'Gasohol 95 Premium', 'Benzine 95', 'Gasohol 91', 'E20', 'E85', 'Diesel B7', 'Diesel B7 Premium'];
const COLORS    = ['#0052cc', '#4f46e5', '#0284c7', '#10b981', '#f59e0b', '#f97316', '#7c3aed', '#9333ea'];

export default function PriceChart({ period = '7d' }) {
  const [data, setData] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchChartData = async () => {
      try {
        setLoading(true);
        const response = await fetch(`/api/charts/${period}`);
        if (!response.ok) throw new Error('Failed to fetch chart data');
        const chartData = await response.json();
        setData(chartData);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    };

    fetchChartData();
  }, [period]);

  if (loading) {
    return <div className="text-center py-8 text-gray-600">Loading chart...</div>;
  }

  if (error) {
    return <div className="text-center py-8 text-red-600">{error}</div>;
  }

  if (data.length === 0) {
    return <div className="text-center py-8 text-gray-600">No data available</div>;
  }

  return (
    <ResponsiveContainer width="100%" height={400}>
      <LineChart data={data} margin={{ top: 10, right: 10, left: 0, bottom: 5 }}>
        <CartesianGrid strokeDasharray="3 3" stroke="#f1f5f9" />
        <XAxis
          dataKey="date"
          tick={{ fontSize: 11, fill: '#94a3b8', fontFamily: 'inherit' }}
          tickLine={false}
          axisLine={{ stroke: '#e2e8f0' }}
          tickFormatter={(v) => {
            const d = new Date(v);
            return d.toLocaleDateString('th-TH', { day: 'numeric', month: 'short' });
          }}
        />
        <YAxis
          domain={['auto', 'auto']}
          tick={{ fontSize: 11, fill: '#94a3b8', fontFamily: 'inherit' }}
          tickLine={false}
          axisLine={false}
          tickFormatter={(v) => `฿${v}`}
          width={50}
        />
        <Tooltip
          contentStyle={{
            background: '#0f172a',
            border: '1px solid #1e293b',
            borderRadius: '12px',
            padding: '10px 14px',
            fontSize: 12,
            color: '#e2e8f0',
          }}
          formatter={(value, name) => [`฿${parseFloat(value).toFixed(2)}`, name]}
          labelFormatter={(label) => {
            const d = new Date(label);
            return d.toLocaleDateString('th-TH', { day: 'numeric', month: 'long', year: 'numeric' });
          }}
        />
        <Legend wrapperStyle={{ display: 'none' }} />
        {OIL_TYPES.map((type, index) => (
          <Line
            key={type}
            type="monotone"
            dataKey={type}
            stroke={COLORS[index]}
            strokeWidth={2}
            dot={false}
            activeDot={{ r: 5, strokeWidth: 0 }}
            connectNulls
          />
        ))}
      </LineChart>
    </ResponsiveContainer>
  );
}
