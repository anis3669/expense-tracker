const currency = import.meta.env.VITE_CURRENCY || 'USD'
const money = new Intl.NumberFormat(undefined, { style: 'currency', currency })

export const formatMoney = (n) => money.format(Number(n) || 0)

export const formatDate = (iso) =>
  new Date(iso + 'T00:00:00').toLocaleDateString(undefined, { day: 'numeric', month: 'short', year: 'numeric' })

export const today = () => new Date().toISOString().slice(0, 10)
export const thisMonth = () => new Date().toISOString().slice(0, 7)
