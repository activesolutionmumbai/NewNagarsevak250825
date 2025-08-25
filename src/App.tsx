import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import './i18n/config';
import Layout from './components/Layout';
import Home from './pages/Home';
import Profile from './pages/Profile';
import WriteProblems from './pages/WriteProblems';
import Contact from './pages/Contact';

function App() {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<Layout />}>
          <Route index element={<Home />} />
          <Route path="profile" element={<Profile />} />
          <Route path="write-problems" element={<WriteProblems />} />
          <Route path="contact" element={<Contact />} />
          {/* Additional routes will be added as pages are built */}
        </Route>
      </Routes>
    </Router>
  );
}

export default App;