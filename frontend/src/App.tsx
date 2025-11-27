import { Routes, Route, Navigate } from 'react-router-dom';
import { useState, useEffect } from 'react';
import { isAuthenticated, clearAuthToken } from './api/httpClient';
import { getCurrentUser } from './api/authApi';
import type { UserDto } from './types';
import MainMenu from './pages/MainMenu';
import DeckList from './pages/DeckList';
import MatchBoard from './pages/MatchBoard';
import Login from './pages/Login';

/**
 * Protected route wrapper
 */
function ProtectedRoute({ children }: { children: React.ReactNode }) {
  if (!isAuthenticated()) {
    return <Navigate to="/login" replace />;
  }
  return <>{children}</>;
}

/**
 * Main App component with routing
 */
function App() {
  const [user, setUser] = useState<UserDto | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    async function loadUser() {
      if (isAuthenticated()) {
        try {
          const response = await getCurrentUser();
          setUser(response.user);
        } catch {
          clearAuthToken();
        }
      }
      setLoading(false);
    }
    loadUser();
  }, []);

  const handleLogin = (loggedUser: UserDto) => {
    setUser(loggedUser);
  };

  const handleLogout = () => {
    clearAuthToken();
    setUser(null);
  };

  if (loading) {
    return (
      <div className="loading-screen">
        <div className="loading-content">
          <h1 className="loading-title">TCG Game</h1>
          <div className="loading-spinner"></div>
        </div>
      </div>
    );
  }

  return (
    <div className="app">
      <Routes>
        <Route
          path="/login"
          element={
            user ? (
              <Navigate to="/" replace />
            ) : (
              <Login onLogin={handleLogin} />
            )
          }
        />
        <Route
          path="/"
          element={
            <ProtectedRoute>
              <MainMenu user={user} onLogout={handleLogout} />
            </ProtectedRoute>
          }
        />
        <Route
          path="/decks"
          element={
            <ProtectedRoute>
              <DeckList />
            </ProtectedRoute>
          }
        />
        <Route
          path="/matches/:matchId"
          element={
            <ProtectedRoute>
              <MatchBoard user={user} />
            </ProtectedRoute>
          }
        />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </div>
  );
}

export default App;

