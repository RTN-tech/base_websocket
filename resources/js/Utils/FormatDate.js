export const formatDate = (value) => {
    if (!value) return null

    if (typeof value === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(value)) {
        return value
    }

    const date = value instanceof Date ? value : new Date(value)

    if (isNaN(date.getTime())) return null

    return date.toISOString().slice(0, 10)
}