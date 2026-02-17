export interface Product {
  id: string
  type: string
  brand: string
  model: string
  capacity: string
  quantity: number
  created_at: string
  updated_at: string
}

export interface Pagination {
  current_page: number
  last_page: number
  total_record: number
  page_size: number
  has_more_page: boolean
}

export interface ApiResponse<T> {
  status: string
  message: string
  data: T
  pagination?: Pagination
}
