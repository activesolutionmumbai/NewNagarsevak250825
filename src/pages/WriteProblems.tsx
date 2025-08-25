import React from 'react';
import { useTranslation } from 'react-i18next';
import ProblemForm from '../components/ProblemForm';

const WriteProblems: React.FC = () => {
  const { t } = useTranslation();

  return (
    <div className="min-h-screen bg-gray-50 py-12">
      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-12">
          <h1 className="text-4xl font-bold text-gray-900 mb-4">{t('nav.writeProblems')}</h1>
          <p className="text-lg text-gray-600">
            Report issues in your area and we'll work to resolve them quickly
          </p>
        </div>

        <ProblemForm />

        <div className="mt-12 bg-blue-50 rounded-lg p-6">
          <h3 className="text-lg font-semibold text-blue-900 mb-4">How it works:</h3>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div className="text-center">
              <div className="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl mx-auto mb-3">1</div>
              <h4 className="font-semibold text-blue-900 mb-2">Submit Problem</h4>
              <p className="text-blue-700 text-sm">Fill out the form with details about your issue</p>
            </div>
            <div className="text-center">
              <div className="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl mx-auto mb-3">2</div>
              <h4 className="font-semibold text-blue-900 mb-2">Instant Notification</h4>
              <p className="text-blue-700 text-sm">You'll receive a WhatsApp confirmation immediately</p>
            </div>
            <div className="text-center">
              <div className="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl mx-auto mb-3">3</div>
              <h4 className="font-semibold text-blue-900 mb-2">Track Progress</h4>
              <p className="text-blue-700 text-sm">Monitor the status: Pending → In Progress → Resolved</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};

export default WriteProblems;