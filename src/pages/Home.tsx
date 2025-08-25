import React, { useState, useEffect } from 'react';
import { useTranslation } from 'react-i18next';
import { Calendar, Users, CheckCircle, Briefcase, MessageSquare, Star } from 'lucide-react';
import HeroSlider from '../components/HeroSlider';
import ProblemForm from '../components/ProblemForm';

interface NewsItem {
  id: number;
  title: string;
  content: string;
  date: string;
  image?: string;
}

interface Testimonial {
  id: number;
  name: string;
  content: string;
  rating: number;
  location: string;
}

interface Problem {
  id: number;
  title: string;
  status: string;
  resolved_date: string;
}

const Home: React.FC = () => {
  const { t } = useTranslation();
  const [news, setNews] = useState<NewsItem[]>([]);
  const [testimonials, setTestimonials] = useState<Testimonial[]>([]);
  const [resolvedProblems, setResolvedProblems] = useState<Problem[]>([]);
  const [stats, setStats] = useState({
    projects: 0,
    beneficiaries: 0,
    volunteers: 0,
    resolved: 0
  });

  useEffect(() => {
    // Fetch data from API
    const fetchData = async () => {
      try {
        const [newsRes, testimonialsRes, problemsRes, statsRes] = await Promise.all([
          fetch('/api/news.php'),
          fetch('/api/testimonials.php'),
          fetch('/api/problems.php?status=resolved&limit=5'),
          fetch('/api/stats.php')
        ]);

        const newsData = await newsRes.json();
        const testimonialsData = await testimonialsRes.json();
        const problemsData = await problemsRes.json();
        const statsData = await statsRes.json();

        setNews(newsData.news || []);
        setTestimonials(testimonialsData.testimonials || []);
        setResolvedProblems(problemsData.problems || []);
        setStats(statsData.stats || stats);
      } catch (error) {
        console.error('Error fetching data:', error);
      }
    };

    fetchData();
  }, []);

  const statItems = [
    { icon: Briefcase, label: 'Projects Completed', value: stats.projects, color: 'text-blue-600' },
    { icon: Users, label: 'Beneficiaries Helped', value: stats.beneficiaries, color: 'text-green-600' },
    { icon: Users, label: 'Volunteers Registered', value: stats.volunteers, color: 'text-purple-600' },
    { icon: CheckCircle, label: 'Issues Resolved', value: stats.resolved, color: 'text-orange-600' }
  ];

  return (
    <div>
      {/* Hero Slider */}
      <HeroSlider />

      {/* Stats Section */}
      <section className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
            {statItems.map((item, index) => (
              <div key={index} className="text-center group">
                <div className={`inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 group-hover:bg-gray-200 transition-colors mb-4 ${item.color}`}>
                  <item.icon className="w-8 h-8" />
                </div>
                <div className="text-3xl font-bold text-gray-900 mb-2">{item.value.toLocaleString()}</div>
                <div className="text-sm text-gray-600">{item.label}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Quick Actions */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="text-3xl font-bold text-gray-900 mb-4">Quick Actions</h2>
            <p className="text-lg text-gray-600">Get involved and make a difference in your community</p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <a
              href="/write-problems"
              className="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 text-center group"
            >
              <MessageSquare className="w-12 h-12 text-primary-600 mx-auto mb-4 group-hover:scale-110 transition-transform" />
              <h3 className="text-lg font-semibold text-gray-900 mb-2">{t('home.writeProblem')}</h3>
              <p className="text-gray-600">Report issues in your area</p>
            </a>

            <a
              href="/membership"
              className="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 text-center group"
            >
              <Users className="w-12 h-12 text-green-600 mx-auto mb-4 group-hover:scale-110 transition-transform" />
              <h3 className="text-lg font-semibold text-gray-900 mb-2">{t('home.joinUs')}</h3>
              <p className="text-gray-600">Become a volunteer</p>
            </a>

            <a
              href="/development-work"
              className="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 text-center group"
            >
              <Briefcase className="w-12 h-12 text-blue-600 mx-auto mb-4 group-hover:scale-110 transition-transform" />
              <h3 className="text-lg font-semibold text-gray-900 mb-2">{t('home.viewProjects')}</h3>
              <p className="text-gray-600">See ongoing projects</p>
            </a>

            <a
              href="/jobs"
              className="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow p-6 text-center group"
            >
              <Calendar className="w-12 h-12 text-purple-600 mx-auto mb-4 group-hover:scale-110 transition-transform" />
              <h3 className="text-lg font-semibold text-gray-900 mb-2">Job Portal</h3>
              <p className="text-gray-600">Find employment opportunities</p>
            </a>
          </div>
        </div>
      </section>

      {/* News & Events */}
      {news.length > 0 && (
        <section className="py-16 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="flex justify-between items-center mb-12">
              <h2 className="text-3xl font-bold text-gray-900">{t('home.recentNews')}</h2>
              <a href="/media" className="text-primary-600 hover:text-primary-700 font-medium">
                {t('common.viewMore')}
              </a>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
              {news.slice(0, 3).map((item) => (
                <article key={item.id} className="bg-gray-50 rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                  {item.image && (
                    <img
                      src={item.image}
                      alt={item.title}
                      className="w-full h-48 object-cover"
                    />
                  )}
                  <div className="p-6">
                    <div className="text-sm text-gray-500 mb-2">{new Date(item.date).toLocaleDateString()}</div>
                    <h3 className="text-lg font-semibold text-gray-900 mb-3">{item.title}</h3>
                    <p className="text-gray-600 line-clamp-3">{item.content}</p>
                  </div>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* Problem Form */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
          <ProblemForm />
        </div>
      </section>

      {/* Testimonials */}
      {testimonials.length > 0 && (
        <section className="py-16 bg-white">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="text-center mb-12">
              <h2 className="text-3xl font-bold text-gray-900 mb-4">{t('home.testimonials')}</h2>
              <p className="text-lg text-gray-600">Voices from our community</p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
              {testimonials.slice(0, 3).map((testimonial) => (
                <div key={testimonial.id} className="bg-gray-50 rounded-lg p-6">
                  <div className="flex items-center mb-4">
                    {[...Array(5)].map((_, i) => (
                      <Star
                        key={i}
                        className={`w-5 h-5 ${
                          i < testimonial.rating ? 'text-yellow-400 fill-current' : 'text-gray-300'
                        }`}
                      />
                    ))}
                  </div>
                  <p className="text-gray-700 mb-4 italic">"{testimonial.content}"</p>
                  <div>
                    <div className="font-semibold text-gray-900">{testimonial.name}</div>
                    <div className="text-sm text-gray-500">{testimonial.location}</div>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      {/* Resolved Problems */}
      {resolvedProblems.length > 0 && (
        <section className="py-16 bg-primary-50">
          <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div className="text-center mb-12">
              <h2 className="text-3xl font-bold text-gray-900 mb-4">{t('home.resolvedProblems')}</h2>
              <p className="text-lg text-gray-600">Recent issues that have been successfully addressed</p>
            </div>

            <div className="space-y-4">
              {resolvedProblems.map((problem) => (
                <div key={problem.id} className="bg-white rounded-lg p-6 flex items-center space-x-4">
                  <CheckCircle className="w-8 h-8 text-green-600" />
                  <div className="flex-1">
                    <h3 className="font-semibold text-gray-900">{problem.title}</h3>
                    <p className="text-sm text-gray-500">
                      Resolved on {new Date(problem.resolved_date).toLocaleDateString()}
                    </p>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}
    </div>
  );
};

export default Home;