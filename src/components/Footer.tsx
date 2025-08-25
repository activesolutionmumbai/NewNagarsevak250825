import React from 'react';
import { useTranslation } from 'react-i18next';
import { Facebook, Instagram, Linkedin, Youtube, Twitter, Mail, Phone, MapPin } from 'lucide-react';

const Footer: React.FC = () => {
  const { t } = useTranslation();

  const socialLinks = [
    { icon: Facebook, href: '#', label: 'Facebook' },
    { icon: Instagram, href: '#', label: 'Instagram' },
    { icon: Linkedin, href: '#', label: 'LinkedIn' },
    { icon: Youtube, href: '#', label: 'YouTube' },
    { icon: Twitter, href: '#', label: 'Twitter' }
  ];

  return (
    <footer className="bg-gray-900 text-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          {/* Contact Info */}
          <div>
            <h3 className="text-lg font-semibold mb-4">{t('nav.contact')}</h3>
            <div className="space-y-3">
              <div className="flex items-center space-x-3">
                <Phone className="w-5 h-5 text-primary-400" />
                <span>+91 98765 43210</span>
              </div>
              <div className="flex items-center space-x-3">
                <Mail className="w-5 h-5 text-primary-400" />
                <span>councillor@nagarsevak.com</span>
              </div>
              <div className="flex items-start space-x-3">
                <MapPin className="w-5 h-5 text-primary-400 mt-0.5" />
                <span>Ward Office, Municipal Corporation<br />City, State - 123456</span>
              </div>
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h3 className="text-lg font-semibold mb-4">{t('home.quickLinks')}</h3>
            <div className="space-y-2">
              <a href="/profile" className="block hover:text-primary-400 transition-colors">{t('nav.profile')}</a>
              <a href="/social-work" className="block hover:text-primary-400 transition-colors">{t('nav.socialWork')}</a>
              <a href="/development-work" className="block hover:text-primary-400 transition-colors">{t('nav.developmentWork')}</a>
              <a href="/write-problems" className="block hover:text-primary-400 transition-colors">{t('nav.writeProblems')}</a>
            </div>
          </div>

          {/* Services */}
          <div>
            <h3 className="text-lg font-semibold mb-4">Services</h3>
            <div className="space-y-2">
              <a href="/membership" className="block hover:text-primary-400 transition-colors">{t('nav.membership')}</a>
              <a href="/jobs" className="block hover:text-primary-400 transition-colors">{t('nav.jobs')}</a>
              <a href="/media" className="block hover:text-primary-400 transition-colors">{t('nav.media')}</a>
              <a href="/gallery" className="block hover:text-primary-400 transition-colors">{t('nav.gallery')}</a>
            </div>
          </div>

          {/* Social Media */}
          <div>
            <h3 className="text-lg font-semibold mb-4">Follow Us</h3>
            <div className="flex space-x-4">
              {socialLinks.map((social, index) => (
                <a
                  key={index}
                  href={social.href}
                  className="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-primary-600 transition-colors"
                  aria-label={social.label}
                >
                  <social.icon className="w-5 h-5" />
                </a>
              ))}
            </div>
          </div>
        </div>

        <div className="border-t border-gray-800 mt-8 pt-8 text-center">
          <p className="text-gray-400">
            © 2025 {t('home.title')}. All rights reserved. Powered by NagarSevak Platform.
          </p>
        </div>
      </div>
    </footer>
  );
};

export default Footer;