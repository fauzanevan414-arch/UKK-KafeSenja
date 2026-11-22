import { useContext } from 'react';

import { CartContext } from './cartContextBase';
import type { CartContextType } from './cartContextBase';

export const useCart = (): CartContextType => {
  const context = useContext(CartContext);

  if (!context) {
    throw new Error('useCart harus digunakan di dalam CartProvider');
  }

  return context;
};