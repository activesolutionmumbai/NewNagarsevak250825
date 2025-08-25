import React, { useState, useEffect } from 'react';
import { useTranslation } from 'react-i18next';
import { User, Award, Heart, Target, Calendar } from 'lucide-react';

interface ProfileData {
  name: string;
  photo: string;
  dob: string;
  address: string;
  education: string;
  occupation: string;
  family: string;
  political_idol: string;
  experience: string;
  plans: string;
  interests: string;
  vision: string;
  expertise: string;
  expectations: string;
  mentor: string;
  party_name: string;
  party_logo: string;
}

const Profile: React.FC = () => {
  const { t } = useTranslation();
  const [profile, setProfile] = useState<ProfileData | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchProfile = async () => {
      try {
        const response = await fetch('/api/profile.php');
        const data = await response.json();
        setProfile(data.profile);
      } catch (error) {
        console.error('Error fetching profile:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchProfile();
  }, []);

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600 mx-auto mb-4"></div>
          <p className="text-gray-600">{t('common.loading')}</p>
        </div>
      </div>
    );
  }

  if (!profile) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <p className="text-gray-600">Profile not found</p>
      </div>
    );
  }

  const profileSections = [
    { key: 'education', icon: Award, color: 'text-blue-600' },
    { key: 'occupation', icon: Briefcase, color: 'text-green-600' },
    { key: 'experience', icon: Calendar, color: 'text-purple-600' },
    { key: 'vision', icon: Target, color: 'text-orange-600' },
    { key: 'interests', icon: Heart, color: 'text-red-600' }
  ];

  return (
    <div className="min-h-screen bg-gray-50 py-12">
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Header */}
        <div className="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
          <div className="bg-gradient-to-r from-primary-600 to-primary-700 px-8 py-12">
            <div className="flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-8">
              <div className="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-lg">
                <img
                  src={profile.photo || 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=400&h=400&fit=crop'}
                  alt={profile.name}
                  className="w-full h-full object-cover"
                />
              </div>
              <div className="text-center md:text-left text-white">
                <h1 className="text-4xl font-bold mb-2">{profile.name}</h1>
                <p className="text-xl opacity-90 mb-4">{t('home.title')}</p>
                {profile.party_name && (
                  <div className="flex items-center justify-center md:justify-start space-x-3">
                    {profile.party_logo && (
                      <img src={profile.party_logo} alt={profile.party_name} className="w-8 h-8" />
                    )}
                    <span className="text-lg">{profile.party_name}</span>
                  </div>
                )}
              </div>
            </div>
          </div>

          <div className="px-8 py-6">
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div>
                <label className="text-sm font-medium text-gray-500">{t('profile.dob')}</label>
                <p className="text-lg text-gray-900">{new Date(profile.dob).toLocaleDateString()}</p>
              </div>
              <div>
                <label className="text-sm font-medium text-gray-500">{t('profile.address')}</label>
                <p className="text-lg text-gray-900">{profile.address}</p>
              </div>
              <div>
                <label className="text-sm font-medium text-gray-500">{t('profile.family')}</label>
                <p className="text-lg text-gray-900">{profile.family}</p>
              </div>
            </div>
          </div>
        </div>

        {/* Profile Sections */}
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {profileSections.map((section) => (
            <div key={section.key} className="bg-white rounded-lg shadow-lg p-8">
              <div className="flex items-center space-x-3 mb-6">
                <section.icon className={`w-6 h-6 ${section.color}`} />
                <h2 className="text-2xl font-bold text-gray-900">{t(`profile.${section.key}`)}</h2>
              </div>
              <p className="text-gray-700 leading-relaxed">
                {profile[section.key as keyof ProfileData] as string}
              </p>
            </div>
          ))}

          {/* Additional Sections */}
          <div className="bg-white rounded-lg shadow-lg p-8">
            <h2 className="text-2xl font-bold text-gray-900 mb-6">{t('profile.plans')}</h2>
            <p className="text-gray-700 leading-relaxed">{profile.plans}</p>
          </div>

          <div className="bg-white rounded-lg shadow-lg p-8">
            <h2 className="text-2xl font-bold text-gray-900 mb-6">{t('profile.expertise')}</h2>
            <p className="text-gray-700 leading-relaxed">{profile.expertise}</p>
          </div>

          <div className="bg-white rounded-lg shadow-lg p-8">
            <h2 className="text-2xl font-bold text-gray-900 mb-6">{t('profile.expectations')}</h2>
            <p className="text-gray-700 leading-relaxed">{profile.expectations}</p>
          </div>

          <div className="bg-white rounded-lg shadow-lg p-8">
            <h2 className="text-2xl font-bold text-gray-900 mb-6">{t('profile.mentor')}</h2>
            <p className="text-gray-700 leading-relaxed">{profile.mentor}</p>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Profile;