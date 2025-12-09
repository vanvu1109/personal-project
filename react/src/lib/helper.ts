export const buildEndpointWithQueryString = (endpoint: string, queryParams?: Record<string, string>) => {
    const basePath = endpoint
    if(!queryParams) return basePath
    const queryString = new URLSearchParams(queryParams).toString()
    return `${basePath}?${queryString ? queryString : ''}`
}

export const sleep = (ms: number) => new Promise(resolve => setTimeout(resolve, ms))