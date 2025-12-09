import { cn } from "@/lib/utils"
import { Button } from "@/components/ui/button"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@/components/ui/card"
import {
  Field,
  FieldDescription,
  FieldGroup,
  // FieldLabel,
} from "@/components/ui/field"
import { Input } from "@/components/ui/input"
import { zodResolver } from "@hookform/resolvers/zod"
import { useForm } from "react-hook-form"
import * as z from "zod"
import { Form, FormField, FormLabel, FormControl, FormMessage, FormItem
} from "@/components/ui/form";
import { useMutation } from "@tanstack/react-query"
import { authService } from "@/service/auth.service"
import type { IApiOk, IApiError, IProcessEntity } from "@/types"
import type { TLoginReponse } from "@/types"
import type { AxiosError } from "axios"
import { useNavigate } from "react-router"
import { useAuth } from "@/store/auth.store"
import CustomButton from "./custom-button"
import { toast } from "sonner"


const formSchema = z.object({
  email: z
    .string()
    .min(2, { message: "Vui lòng nhập email" }),
  password: z
    .string()
    .min(2, { message: "Vuiện nhập password" }),
})

export type TLoginRequest = z.infer<typeof formSchema>
export function LoginForm({
  className,
  ...props
}: React.ComponentProps<"div">) {

  const form = useForm<TLoginRequest>({
    resolver: zodResolver(formSchema),
    defaultValues: {
      email: "test@example.com",
      password: "password",
    },
  })

  const navigate = useNavigate()

 const authenticate = useMutation<
  IApiOk<TLoginReponse>,
  AxiosError<IApiError<IProcessEntity<TLoginRequest>>>,
  TLoginRequest
>({
  mutationFn: authService.login,
  onSuccess: (res) => {
    const { accessToken, expiresAt, user } = res.data

    useAuth.getState().setAuth(accessToken, Number(expiresAt), user)

    toast.success("Đăng nhập thành công!")
    navigate("/dashboard")
  },
  onError: (error) => {
    const message =
      error.response?.data?.message || "Đăng nhập thất bại, vui lòng thử lại!"
    toast.error(message)
  }
})

  const submit = (values: TLoginRequest) => {
    authenticate.mutate(values)

  }
  return (
    <div className={cn("flex flex-col gap-6", className)} {...props}>
      <Card>
        <CardHeader>
          <CardTitle>Login to your account</CardTitle>
          <CardDescription>
            Enter your email below to login to your account
          </CardDescription>
        </CardHeader>
        <CardContent>
          <Form {...form}>
            <form onSubmit={form.handleSubmit(submit)}>
            <FieldGroup>
              <FormField
                  control = {form.control}
                  name="email"
                  render={({ field }) => (
                    <FormItem>
                      <FormLabel>Email</FormLabel>
                      <FormControl>
                        <Input autoComplete="off" placeholder="Nhập email của bạn" {...field} />
                      </FormControl>
                      <FormMessage />
                    </FormItem>
                  )}
              >
              </FormField>
              <FormField
                  control = {form.control}
                  name="password"
                  render={({ field }) => (
                    <FormItem>
                      <FormLabel>
                        Password
                         <a
                          href="#"
                          className="ml-auto inline-block text-sm underline-offset-4 hover:underline"
                        >
                          Forgot your password?
                        </a>
                      </FormLabel>
                      <FormControl>
                        <Input type="password" autoComplete="off" placeholder="Nhập mật khẩu của bạn" {...field} />
                      </FormControl>
                      <FormMessage />
                    </FormItem>
                  )}
              >
              </FormField>
              <Field>
                <CustomButton 
                  title="Đăng nhập"
                  classname="cursor-pointer"
                  type="submit"
                  processing={authenticate.isPending}
                />
                <Button variant="outline" type="button">
                  Login with Google
                </Button>
                <FieldDescription className="text-center">
                  Don&apos;t have an account? <a href="#">Sign up</a>
                </FieldDescription>
              </Field>
            </FieldGroup>
          </form>
          </Form>
        </CardContent>
      </Card>
    </div>
  )
}
