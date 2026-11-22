import { IonApp, IonRouterOutlet, setupIonicReact } from '@ionic/react';
import { IonReactRouter } from '@ionic/react-router';
import { Navigate, Route } from 'react-router-dom';

import { CartProvider } from './context/CartContext';
import Akun from './pages/Akun';
import GantiPassword from './pages/GantiPassword';
import Home from './pages/Home';
import Menu from './pages/Menu';
import Pesanan from './pages/Pesanan';
import Register from './pages/Register';
import Riwayat from './pages/Riwayat';
import ProtectedRoute from './routes/ProtectedRoute';

import '@ionic/react/css/core.css';
import '@ionic/react/css/normalize.css';
import '@ionic/react/css/structure.css';
import '@ionic/react/css/typography.css';
import '@ionic/react/css/padding.css';
import '@ionic/react/css/float-elements.css';
import '@ionic/react/css/text-alignment.css';
import '@ionic/react/css/text-transformation.css';
import '@ionic/react/css/flex-utils.css';
import '@ionic/react/css/display.css';

import './theme/variables.css';

setupIonicReact();

const App: React.FC = () => (
  <IonApp>
  <CartProvider>
    <IonReactRouter>
      <IonRouterOutlet>
        <Route path="/home" element={<Home />} />
  <Route path="/register" element={<Register />} />

  <Route
  path="/ganti-password"
  element={
    <ProtectedRoute>
      <GantiPassword />
    </ProtectedRoute>
  }
/>

  <Route
    path="/menu"
    element={
      <ProtectedRoute>
        <Menu />
      </ProtectedRoute>
    }
  />

  <Route
    path="/pesanan"
    element={
      <ProtectedRoute>
        <Pesanan />
      </ProtectedRoute>
    }
  />

  <Route
    path="/riwayat"
    element={
      <ProtectedRoute>
        <Riwayat />
      </ProtectedRoute>
    }
  />

  <Route
    path="/akun"
    element={
      <ProtectedRoute>
        <Akun />
      </ProtectedRoute>
    }
  />

  <Route path="/" element={<Navigate to="/home" replace />} />
      </IonRouterOutlet>
     </IonReactRouter>
    </CartProvider>
  </IonApp>
);

export default App;
