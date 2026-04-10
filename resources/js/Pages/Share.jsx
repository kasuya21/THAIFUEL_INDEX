import React, { useState, useEffect } from 'react';

export default function Share() {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [imageUrl, setImageUrl] = useState(null);

  const generateShareImage = async () => {
    try {
      setLoading(true);
      setError(null);

      const response = await fetch('/api/share-image', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || '',
        },
      });

      if (!response.ok) throw new Error('Failed to generate image');
      const data = await response.json();
      setImageUrl(data.image_url);
    } catch (err) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const downloadImage = () => {
    if (!imageUrl) return;
    const link = document.createElement('a');
    link.href = imageUrl;
    link.download = `oil-prices-${new Date().toISOString().split('T')[0]}.png`;
    link.click();
  };

  return (
    <div>
      <div className="mb-8">
        <h1 className="text-4xl font-bold text-gray-900 mb-2">Share Oil Prices</h1>
        <p className="text-gray-600">Generate and share today's oil prices on social media</p>
      </div>

      <div className="max-w-2xl mx-auto">
        {error && (
          <div className="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
            {error}
          </div>
        )}

        {/* Generate Button */}
        <button
          onClick={generateShareImage}
          disabled={loading}
          className="w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 disabled:bg-gray-400 transition-colors mb-6"
        >
          {loading ? 'Generating...' : 'Generate Share Image'}
        </button>

        {/* Image Preview */}
        {imageUrl && (
          <div className="bg-white rounded-lg shadow p-6">
            <h2 className="text-xl font-semibold text-gray-900 mb-4">Preview:</h2>
            <img
              src={imageUrl}
              alt="Share preview"
              className="w-full rounded-lg mb-6 border border-gray-200"
            />

            {/* Action Buttons */}
            <div className="flex gap-4">
              <button
                onClick={downloadImage}
                className="flex-1 bg-green-600 text-white py-2 rounded-lg font-medium hover:bg-green-700 transition-colors"
              >
                Download PNG
              </button>
              <button
                onClick={() => {
                  const text = `Check out today's oil prices! ${window.location.origin}`;
                  if (navigator.share) {
                    navigator.share({
                      title: 'Oil Prices',
                      text: text,
                      url: window.location.href,
                    });
                  }
                }}
                className="flex-1 bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors"
              >
                Share
              </button>
            </div>
          </div>
        )}
      </div>
    </div>
  );
}
