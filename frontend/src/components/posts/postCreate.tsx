import { useState, type Dispatch, type SetStateAction } from "react"
import { useForm, type SubmitHandler } from "react-hook-form"
import { zodResolver } from "@hookform/resolvers/zod"
import { postSchema, type postSchemType } from "../../schema/post.schema"
import { getAllPostApi } from "../../lib/services/posts/getAllPostApi"
import { createPostApi } from "../../lib/services/posts/createPostApi"
import type { Post } from "../../types/Post"

type Props = {
    setPostList: Dispatch<SetStateAction<Post[]>>,
    setIsLoading: Dispatch<SetStateAction<boolean>>,
    setIsOpenModal: Dispatch<SetStateAction<boolean>>
}

export default function PostCreate({ setPostList, setIsLoading, setIsOpenModal }: Props) {
    const {
        register,
        handleSubmit,
        reset,
        formState: { errors, isSubmitting }
    } = useForm<postSchemType>({
        resolver: zodResolver(postSchema),
        defaultValues: {
            title: "",
            description: ""
        },
    })

    const submit: SubmitHandler<postSchemType> = async (data) => {
        try {
            await createPostApi(data)
            reset()

            setIsLoading(true);
            const { posts } = await getAllPostApi();
            setPostList(posts);
            setIsLoading(false);
            setIsOpenModal(false);

        } catch (error) {
            console.log(error);
        }
    }
    return (
        <div>
            <h2 className="text-3xl font-bold">New Post</h2>

            <form onSubmit={handleSubmit(submit)}>
                <div>
                    <label>Title</label>
                    <input {...register("title")} type="text" className="input" placeholder="Post title" />
                    {errors.title && <p role="alert" className="text-red-500">{errors.title.message}</p>}
                </div>
                <div>
                    <label>Description</label>
                    <textarea {...register("description")} className="input" placeholder="Post description"></textarea>
                    {errors.description && <p role="alert" className="text-red-500">{errors.description.message}</p>}
                </div>
                <div>
                    <button className="bg-green-600 text-white px-3 py-1 rounded-md" disabled={isSubmitting}>{isSubmitting ? 'Creating ...' : 'Create'}</button>
                </div>
            </form>
        </div>
    )
}
